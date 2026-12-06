"""Focused safety checks for the separate concurrency harness."""

import ast
import json
import os
import runpy
from pathlib import Path
import socket
import subprocess
import sys
import tempfile
import threading
import time
import unittest
from unittest import mock
import urllib.error
import urllib.parse
import urllib.request


def isolated_environment(config, scratch):
    env = os.environ.copy()
    env.update({
        'APP_ENV': 'testing', 'DB_CONNECTION': 'mysql', 'DB_URL': '',
        'DB_HOST': '127.0.0.1', 'DB_PORT': str(config['port']),
        'DB_DATABASE': 'laundryku_testing', 'DB_USERNAME': config['user'],
        'DB_PASSWORD': config['password'],
        'LAUNDRYKU_TEST_DATADIR': os.environ.get('LAUNDRYKU_RACE_DATADIR',
                                               str(scratch / 'laundryku-concurrency-db')),
        'LAUNDRYKU_TEST_SCRATCH': str(scratch),
        'LAUNDRYKU_RACE_FIXTURE': str(scratch / 'nonexistent-concurrency-parent/fixture.json'),
        'LAUNDRYKU_RACE_SIGNALS': str(scratch / 'laundryku-concurrency-signals'),
    })
    return env


def synthetic_count(env):
    result = subprocess.run(['php', 'artisan', 'tinker', '--execute',
        'echo App\\Models\\Business::where("code", "like", "SR%")->count();'],
        cwd=REPO, env=env, capture_output=True, text=True, timeout=60)
    if result.returncode:
        raise RuntimeError(result.stderr)
    return int(result.stdout.strip())


def credentials():
    path = Path(os.environ.get('LAUNDRYKU_RACE_CREDENTIALS',
                               SCRATCH / 'laundryku-concurrency-credentials.json'))
    if not path.is_file():
        raise unittest.SkipTest('Disposable test MySQL credentials unavailable.')
    return json.loads(path.read_text(encoding='utf-8'))


REPO = Path(__file__).resolve().parents[2]
HARNESS = REPO / 'tests/Concurrency/shift_close_assignment.py'
HELPER = REPO / 'tests/Concurrency/ShiftCloseAssignment.php'
SCRATCH = Path.home() / 'AppData/Local/hermes/cache/scratch'


class HarnessSafetyTest(unittest.TestCase):
    def test_optimized_python_still_checks_incorrect_result(self):
        source = HARNESS.read_text(encoding='utf-8')
        module = ast.parse(source)
        checks = [node for node in ast.walk(module) if isinstance(node, ast.Assert)]
        self.assertFalse(checks, 'Python -O must not strip HTTP and database checks.')

    def test_http_server_has_no_unmanaged_artisan_child(self):
        source = HARNESS.read_text(encoding='utf-8')
        self.assertNotIn("'artisan', 'serve'", source)
        self.assertIn("'-S'", source)

    def test_http_server_shuts_down_without_leaving_listener(self):
        with socket.socket() as sock:
            sock.bind(('127.0.0.1', 0))
            port = sock.getsockname()[1]
        probe = subprocess.run([sys.executable, '-c',
            'import os,runpy,sys;'
            'args=sys.argv[1:];'
            'os.environ["LAUNDRYKU_RACE_CREDENTIALS"]=args[0];'
            'module=runpy.run_path(args[1],run_name="safety_probe");'
            'server=module["start_server"](int(args[2]));'
            'module["stop_server"](server);'
            'sys.exit(0 if server.poll() is not None else 1)',
            str(Path(os.environ.get('LAUNDRYKU_RACE_CREDENTIALS',
                                    SCRATCH / 'laundryku-concurrency-credentials.json'))),
            str(HARNESS), str(port)],
            cwd=REPO, capture_output=True, text=True, timeout=65)
        self.assertEqual(probe.returncode, 0, probe.stderr)
        with socket.socket() as sock:
            self.assertNotEqual(sock.connect_ex(('127.0.0.1', port)), 0,
                                'An HTTP listener survived stopping the harness.')

    def test_router_binds_each_request_to_its_database_connection(self):
        config = credentials()
        env = isolated_environment(config, SCRATCH)
        fixture = SCRATCH / 'laundryku-concurrency-fixture.json'
        signals = SCRATCH / 'laundryku-concurrency-signals'
        self.assertFalse(fixture.exists())
        self.assertFalse(signals.exists())
        env.update({'LAUNDRYKU_RACE_FIXTURE': str(fixture),
                    'LAUNDRYKU_RACE_SIGNALS': str(signals),
                    'SESSION_DRIVER': 'file', 'CACHE_STORE': 'array'})
        check = subprocess.run(['php', str(HELPER), 'check'], cwd=REPO, env=env,
                               capture_output=True, text=True, timeout=60)
        self.assertEqual(check.returncode, 0, check.stderr)
        setup = subprocess.run(['php', str(HELPER), 'setup'], cwd=REPO, env=env,
                               capture_output=True, text=True, timeout=60)
        self.assertEqual(setup.returncode, 0, setup.stderr)
        with socket.socket() as sock:
            sock.bind(('127.0.0.1', 0))
            port = sock.getsockname()[1]
        server = None
        try:
            ids = json.loads(fixture.read_text(encoding='utf-8'))
            signals.mkdir()
            router = REPO / 'tests/Concurrency/HttpProbeRouter.php'
            server = subprocess.Popen(['php', '-S', f'127.0.0.1:{port}', str(router)],
                                      cwd=REPO / 'public', env=env,
                                      stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
            import time
            for _ in range(120):
                try:
                    urllib.request.urlopen(f'http://127.0.0.1:{port}/login', timeout=2).close()
                    break
                except (urllib.error.URLError, TimeoutError):
                    time.sleep(0.1)
            else:
                self.fail('HTTP test server did not start.')
            body = urllib.parse.urlencode({'_method': 'PATCH'}).encode()
            request = urllib.request.Request(
                f'http://127.0.0.1:{port}/shifts/{ids["shift"]}/close',
                data=body, method='POST', headers={'Accept': 'application/json'})
            with self.assertRaises(urllib.error.HTTPError) as failure:
                urllib.request.urlopen(request, timeout=20)
            self.assertEqual(failure.exception.code, 419)
            failure.exception.close()
            mapping = json.loads((signals / 'request-close').read_text(encoding='utf-8'))
            self.assertEqual(mapping['shift'], ids['shift'])
            self.assertGreater(mapping['connection'], 0)
        finally:
            if server is not None:
                server.terminate()
                try:
                    server.wait(timeout=5)
                except subprocess.TimeoutExpired:
                    server.kill()
                    server.wait()
            if signals.exists():
                for item in signals.iterdir():
                    item.unlink()
                signals.rmdir()
            cleanup = subprocess.run(['php', str(HELPER), 'cleanup'], cwd=REPO, env=env,
                                     capture_output=True, text=True, timeout=60)
            self.assertEqual(cleanup.returncode, 0, cleanup.stderr)
            self.assertFalse(fixture.exists())

    def test_waiter_filter_rejects_foreign_lock_and_wrong_request(self):
        os.environ['LAUNDRYKU_RACE_CREDENTIALS'] = str(Path(os.environ.get(
            'LAUNDRYKU_RACE_CREDENTIALS', SCRATCH / 'laundryku-concurrency-credentials.json')))
        module = runpy.run_path(str(HARNESS), run_name='safety_probe')
        filter_waiters = module['filter_waiters']
        shift, blocker = 42, 301
        connections = {'close': 50001, 'assign': 50002}
        rows = [
            {'thread': 1, 'lock_data': '43', 'blocker': blocker, 'connection': 50001},
            {'thread': 2, 'lock_data': str(shift), 'blocker': 999, 'connection': 50001},
            {'thread': 3, 'lock_data': str(shift), 'blocker': blocker, 'connection': 50001},
            {'thread': 4, 'lock_data': str(shift), 'blocker': blocker, 'connection': 50002},
            {'thread': 5, 'lock_data': str(shift), 'blocker': blocker, 'connection': 59999},
        ]
        self.assertEqual(filter_waiters(rows, shift, blocker, connections),
                         {'close': 3, 'assign': 4})

    def test_guard_rejects_parent_traversal_even_before_writes(self):
        env = isolated_environment(credentials(), SCRATCH)
        env['LAUNDRYKU_RACE_FIXTURE'] = str(SCRATCH / '..' / 'outside-fixture.json')
        result = subprocess.run(['php', str(HELPER), 'check'], cwd=REPO, env=env,
                                capture_output=True, text=True, timeout=60)
        self.assertNotEqual(result.returncode, 0, 'Path traversal passed the scratch guard.')

    def test_setup_reserves_fixture_exclusively(self):
        source = HELPER.read_text(encoding='utf-8')
        self.assertIn("fopen($fixturePath, 'x')", source,
                      'Checking file_exists before file_put_contents is not exclusive.')

    def test_second_setup_cannot_replace_live_fixture(self):
        env = isolated_environment(credentials(), SCRATCH)
        fixture = SCRATCH / 'laundryku-safety-reservation.json'
        env['LAUNDRYKU_RACE_FIXTURE'] = str(fixture)
        self.assertFalse(fixture.exists(), 'Inspect an earlier failed test before retrying.')
        before = synthetic_count(env)
        first = subprocess.run(['php', str(HELPER), 'setup'], cwd=REPO, env=env,
                               capture_output=True, text=True, timeout=60)
        self.assertEqual(first.returncode, 0, first.stderr)
        try:
            original = fixture.read_bytes()
            second = subprocess.run(['php', str(HELPER), 'setup'], cwd=REPO, env=env,
                                    capture_output=True, text=True, timeout=60)
            self.assertNotEqual(second.returncode, 0, 'The second setup replaced a live fixture.')
            self.assertEqual(fixture.read_bytes(), original)
            self.assertEqual(synthetic_count(env), before + 1)
        finally:
            if fixture.exists():
                cleanup = subprocess.run(['php', str(HELPER), 'cleanup'], cwd=REPO,
                                         env=env, capture_output=True, text=True, timeout=60)
                self.assertEqual(cleanup.returncode, 0, cleanup.stderr)
        self.assertEqual(synthetic_count(env), before)

    def test_scenario_releases_holder_before_joining_failed_request(self):
        os.environ['LAUNDRYKU_RACE_CREDENTIALS'] = str(Path(os.environ.get(
            'LAUNDRYKU_RACE_CREDENTIALS', SCRATCH / 'laundryku-concurrency-credentials.json')))
        module = runpy.run_path(str(HARNESS), run_name='safety_probe')
        released = threading.Event()
        source_globals = module['scenario'].__globals__
        with tempfile.TemporaryDirectory(dir=SCRATCH) as temporary:
            folder = Path(temporary)
            signal = folder / 'signals'
            fixture = folder / 'fixture.json'
            def helper(action, timeout=15):
                if action == 'setup':
                    fixture.write_text(json.dumps({'shift': 1, 'password': 'synthetic',
                        'cashier_username': 'a', 'owner_username': 'b'}), encoding='utf-8')
                if action == 'cleanup':
                    if not released.is_set():
                        raise AssertionError('Cleanup ran before holder release.')
                    fixture.unlink()
                return ''
            class Holder:
                returncode = None
                def poll(self):
                    return None if not (signal / 'release').exists() else 0
                def wait(self, timeout=None):
                    if not (signal / 'release').exists():
                        raise TimeoutError('The holder was not released promptly.')
                    self.returncode = 0
                def kill(self):
                    released.set()
            holder = Holder()
            def run_request(*args):
                args[-1].set()
                deadline = time.monotonic() + 5
                while time.monotonic() < deadline:
                    if (signal / 'release').exists():
                        released.set()
                        return 200
                    time.sleep(0.01)
                raise TimeoutError('Pool joined before holder release.')
            def begin_holder(*_args, **_kwargs):
                (signal / 'ready').write_text('31', encoding='ascii')
                return holder
            with mock.patch.dict(source_globals, {
                'FIXTURE': fixture, 'SIGNALS': signal, 'helper': helper,
                'login': lambda *_: ('http://synthetic', None, ''),
                'send': run_request, 'request_connection': lambda *_: 41,
                'wait_for': lambda *_: (_ for _ in ()).throw(AssertionError('waiter missing')),
            }), mock.patch.object(source_globals['subprocess'], 'Popen', side_effect=begin_holder):
                with self.assertRaisesRegex(AssertionError, 'waiter missing'):
                    module['scenario']('assign', (18001, 18002))
            self.assertTrue(released.is_set())
            self.assertFalse(fixture.exists())

    def test_cleanup_recovers_ready_file_without_committed_rows(self):
        env = isolated_environment(credentials(), SCRATCH)
        fixture = SCRATCH / 'laundryku-safety-ready-orphan.json'
        env['LAUNDRYKU_RACE_FIXTURE'] = str(fixture)
        self.assertFalse(fixture.exists(), 'Inspect an earlier failed test before retrying.')
        code = 'SR' + os.urandom(6).hex()
        before = synthetic_count(env)
        fixture.write_text(json.dumps({'state': 'ready', 'code': code, 'business': 0}),
                           encoding='utf-8')
        try:
            result = subprocess.run(['php', str(HELPER), 'cleanup'], cwd=REPO, env=env,
                                    capture_output=True, text=True, timeout=60)
            self.assertEqual(result.returncode, 0, result.stderr)
            self.assertFalse(fixture.exists())
            self.assertEqual(synthetic_count(env), before)
        finally:
            if fixture.exists():
                fixture.unlink()

    def test_cleanup_recovers_uncommitted_fixture_file(self):
        env = isolated_environment(credentials(), SCRATCH)
        fixture = SCRATCH / 'laundryku-safety-recovery-fixture.json'
        env['LAUNDRYKU_RACE_FIXTURE'] = str(fixture)
        self.assertFalse(fixture.exists(), 'Inspect an earlier failed test before retrying.')
        before = synthetic_count(env)
        fixture.write_text(json.dumps({'state': 'creating', 'code': 'SR000000000000'}),
                           encoding='utf-8')
        try:
            result = subprocess.run(['php', str(HELPER), 'cleanup'], cwd=REPO, env=env,
                                    capture_output=True, text=True, timeout=60)
            self.assertEqual(result.returncode, 0, result.stderr)
            self.assertFalse(fixture.exists())
            self.assertEqual(synthetic_count(env), before)
        finally:
            if fixture.exists():
                fixture.unlink()

    def test_cleanup_reports_file_removal_failure_and_can_retry(self):
        env = isolated_environment(credentials(), SCRATCH)
        fixture = SCRATCH / 'laundryku-safety-unlink-failure.json'
        env['LAUNDRYKU_RACE_FIXTURE'] = str(fixture)
        self.assertFalse(fixture.exists(), 'Inspect an earlier failed test before retrying.')
        before = synthetic_count(env)
        setup = subprocess.run(['php', str(HELPER), 'setup'], cwd=REPO, env=env,
                               capture_output=True, text=True, timeout=60)
        self.assertEqual(setup.returncode, 0, setup.stderr)
        try:
            failing_env = {**env, 'LAUNDRYKU_RACE_FORCE_UNLINK_FAILURE': '1'}
            failure = subprocess.run(['php', str(HELPER), 'cleanup'], cwd=REPO,
                                     env=failing_env, capture_output=True, text=True, timeout=60)
            self.assertNotEqual(failure.returncode, 0, 'A failed unlink was reported as success.')
            self.assertTrue(fixture.exists(), 'A failed unlink must leave the fixture for recovery.')
            self.assertEqual(synthetic_count(env), before)
        finally:
            if fixture.exists():
                retry = subprocess.run(['php', str(HELPER), 'cleanup'], cwd=REPO,
                                       env=env, capture_output=True, text=True, timeout=60)
                self.assertEqual(retry.returncode, 0, retry.stderr)
        self.assertFalse(fixture.exists())
        self.assertEqual(synthetic_count(env), before)

    def test_cleanup_rejects_cross_fixture_id_without_deleting_either(self):
        config = credentials()
        base = isolated_environment(config, SCRATCH)
        envs = []
        for name in ('cleanup-a', 'cleanup-b'):
            env = dict(base)
            env['LAUNDRYKU_RACE_FIXTURE'] = str(SCRATCH / f'laundryku-safety-{name}.json')
            self.assertFalse(Path(env['LAUNDRYKU_RACE_FIXTURE']).exists())
            envs.append(env)
        before = synthetic_count(base)
        originals = {}
        try:
            for env in envs:
                result = subprocess.run(['php', str(HELPER), 'setup'], cwd=REPO, env=env,
                                        capture_output=True, text=True, timeout=60)
                self.assertEqual(result.returncode, 0, result.stderr)
            for env in envs:
                path = Path(env['LAUNDRYKU_RACE_FIXTURE'])
                originals[path] = path.read_text(encoding='utf-8')
            a, b = list(originals)
            tampered = json.loads(originals[a])
            tampered['payment'] = json.loads(originals[b])['payment']
            a.write_text(json.dumps(tampered), encoding='utf-8')
            result = subprocess.run(['php', str(HELPER), 'cleanup'], cwd=REPO,
                                    env=envs[0], capture_output=True, text=True, timeout=60)
            self.assertNotEqual(result.returncode, 0, 'Cross-fixture cleanup was accepted.')
            self.assertEqual(synthetic_count(base), before + 2)
        finally:
            for path, text in originals.items():
                if path.exists():
                    path.write_text(text, encoding='utf-8')
            for env in envs:
                if Path(env['LAUNDRYKU_RACE_FIXTURE']).exists():
                    result = subprocess.run(['php', str(HELPER), 'cleanup'], cwd=REPO,
                                            env=env, capture_output=True, text=True, timeout=60)
                    self.assertEqual(result.returncode, 0, result.stderr)
        self.assertEqual(synthetic_count(base), before)

    def test_inspect_refuses_foreign_payment_id_without_touching_rows(self):
        config = credentials()
        base = isolated_environment(config, SCRATCH)
        envs = []
        for name in ('a', 'b'):
            env = dict(base)
            env['LAUNDRYKU_RACE_FIXTURE'] = str(SCRATCH / f'laundryku-safety-ownership-{name}.json')
            self.assertFalse(Path(env['LAUNDRYKU_RACE_FIXTURE']).exists())
            envs.append(env)
        before = synthetic_count(base)
        try:
            for env in envs:
                result = subprocess.run(['php', str(HELPER), 'setup'], cwd=REPO, env=env,
                                        capture_output=True, text=True, timeout=60)
                self.assertEqual(result.returncode, 0, result.stderr)
            path = Path(envs[0]['LAUNDRYKU_RACE_FIXTURE'])
            original = path.read_text(encoding='utf-8')
            other = json.loads(Path(envs[1]['LAUNDRYKU_RACE_FIXTURE']).read_text(encoding='utf-8'))
            tampered = json.loads(original)
            tampered['payment'] = other['payment']
            path.write_text(json.dumps(tampered), encoding='utf-8')
            try:
                inspect = subprocess.run(['php', str(HELPER), 'inspect'], cwd=REPO,
                                         env=envs[0], capture_output=True, text=True, timeout=60)
                self.assertNotEqual(inspect.returncode, 0,
                                    'A payment from another fixture was accepted.')
                self.assertEqual(synthetic_count(base), before + 2)
            finally:
                path.write_text(original, encoding='utf-8')
        finally:
            for env in envs:
                if Path(env['LAUNDRYKU_RACE_FIXTURE']).exists():
                    result = subprocess.run(['php', str(HELPER), 'cleanup'], cwd=REPO,
                                            env=env, capture_output=True, text=True, timeout=60)
                    self.assertEqual(result.returncode, 0, result.stderr)
        self.assertEqual(synthetic_count(base), before)

    def test_fixture_file_write_failure_rolls_back_synthetic_rows(self):
        env = isolated_environment(credentials(), SCRATCH)
        fixture = Path(env['LAUNDRYKU_RACE_FIXTURE'])
        self.assertFalse(fixture.parent.exists(), 'Failure injection needs a missing directory.')
        check = subprocess.run(['php', str(HELPER), 'check'], cwd=REPO, env=env,
                               capture_output=True, text=True, timeout=60)
        self.assertEqual(check.returncode, 0, check.stderr)
        before = synthetic_count(env)
        result = subprocess.run(['php', str(HELPER), 'setup'], cwd=REPO, env=env,
                                capture_output=True, text=True, timeout=60)
        self.assertNotEqual(result.returncode, 0)
        self.assertIn('Fixture IDs could not be written', result.stderr)
        self.assertFalse(fixture.exists())
        self.assertEqual(synthetic_count(env), before,
                         'A failed fixture-file write must not commit a synthetic business.')


if __name__ == '__main__':
    unittest.main()
