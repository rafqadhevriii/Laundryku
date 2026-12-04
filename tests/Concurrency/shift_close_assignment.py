"""Exercise both cash-shift close/reconciliation orders on a disposable MySQL server.

Set LAUNDRYKU_RACE_CREDENTIALS to a JSON file inside Hermes scratch with
user, password, root_password, and port for the isolated MySQL instance.
"""

import concurrent.futures
import http.cookiejar
import json
import os
from pathlib import Path
import re
import socket
import subprocess
import threading
import time
import urllib.error
import urllib.parse
import urllib.request

REPO = Path(__file__).resolve().parents[2]
HELPER = REPO / 'tests/Concurrency/ShiftCloseAssignment.php'
SCRATCH = Path.home() / 'AppData/Local/hermes/cache/scratch'
CREDENTIALS = Path(os.environ['LAUNDRYKU_RACE_CREDENTIALS']).resolve()
FIXTURE = SCRATCH / 'laundryku-concurrency-fixture.json'
SIGNALS = SCRATCH / 'laundryku-concurrency-signals'

if SCRATCH.resolve() not in CREDENTIALS.parents or not CREDENTIALS.is_file():
    raise RuntimeError('Credentials must be a file inside Hermes scratch.')
secrets = json.loads(CREDENTIALS.read_text(encoding='utf-8'))
if not 0 < int(secrets['port']) < 65536:
    raise RuntimeError('Invalid isolated MySQL port.')
DATADIR = Path(os.environ.get('LAUNDRYKU_RACE_DATADIR', SCRATCH / 'laundryku-concurrency-db')).resolve()
if SCRATCH.resolve() not in DATADIR.parents:
    raise RuntimeError('Disposable MySQL datadir must be inside Hermes scratch.')
ENV = os.environ.copy()
ENV.update({
    'APP_ENV': 'testing', 'DB_CONNECTION': 'mysql', 'DB_URL': '',
    'DB_HOST': '127.0.0.1', 'DB_PORT': str(secrets['port']),
    'DB_DATABASE': 'laundryku_testing', 'DB_USERNAME': secrets['user'],
    'DB_PASSWORD': secrets['password'], 'SESSION_DRIVER': 'file',
    'CACHE_STORE': 'array', 'QUEUE_CONNECTION': 'sync',
    'LAUNDRYKU_TEST_DATADIR': str(DATADIR),
    'LAUNDRYKU_TEST_SCRATCH': str(SCRATCH),
    'LAUNDRYKU_RACE_FIXTURE': str(FIXTURE),
    'LAUNDRYKU_RACE_SIGNALS': str(SIGNALS),
    'LAUNDRYKU_TEST_CREDENTIALS': str(CREDENTIALS),
})


def helper(action, timeout=15):
    result = subprocess.run(['php', str(HELPER), action], cwd=REPO, env=ENV,
                            capture_output=True, text=True, timeout=timeout)
    if result.returncode:
        raise RuntimeError(f'{action} failed (exit {result.returncode}): {result.stderr[-450:]}')
    return result.stdout.strip()


def available_port():
    with socket.socket() as sock:
        sock.bind(('127.0.0.1', 0))
        return sock.getsockname()[1]


def start_server(port):
    env = {**ENV, 'APP_URL': f'http://127.0.0.1:{port}', 'SESSION_SECURE_COOKIE': 'false'}
    router = REPO / 'tests/Concurrency/HttpProbeRouter.php'
    server = subprocess.Popen(['php', '-S', f'127.0.0.1:{port}', str(router)],
                              cwd=REPO / 'public', env=env, stdout=subprocess.DEVNULL,
                              stderr=subprocess.DEVNULL)
    try:
        deadline = time.monotonic() + 15
        while time.monotonic() < deadline:
            if server.poll() is not None:
                raise RuntimeError(f'HTTP server exited on port {port}')
            try:
                with urllib.request.urlopen(f'http://127.0.0.1:{port}/login', timeout=2) as response:
                    if response.status == 200:
                        return server
            except (urllib.error.URLError, TimeoutError):
                time.sleep(0.1)
        raise RuntimeError(f'HTTP server did not start on port {port}')
    except BaseException:
        stop_server(server)
        raise


def stop_server(server):
    if server.poll() is None:
        server.terminate()
        try:
            server.wait(timeout=5)
        except subprocess.TimeoutExpired:
            server.kill()
            server.wait()


def login(port, username, password):
    origin = f'http://127.0.0.1:{port}'
    opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
    with opener.open(origin + '/login', timeout=15) as response:
        html = response.read().decode('utf-8')
    match = re.search(r'name="_token"\s+value="([^"]+)"', html)
    if not match:
        raise RuntimeError('Login CSRF token missing.')
    form = urllib.parse.urlencode({'_token': match.group(1), 'username': username, 'password': password})
    with opener.open(urllib.request.Request(origin + '/login', data=form.encode(), method='POST'), timeout=15) as response:
        response.read()
        if not response.url.endswith('/dashboard'):
            raise RuntimeError('The synthetic user did not log in.')
    with opener.open(origin + '/shifts', timeout=15) as response:
        html = response.read().decode('utf-8')
    match = re.search(r'<input[^>]+name="_token"[^>]+value="([^"]+)"', html)
    if not match:
        raise RuntimeError('Authenticated CSRF token missing.')
    return origin, opener, match.group(1)


def send(context, action, fixture, begun):
    origin, opener, token = context
    if action == 'assign':
        path = f"/owner/payment-reconciliation/{fixture['payment']}"
        form = {'_token': token, '_method': 'PATCH', 'decision': 'assign',
                'cash_shift_id': fixture['shift'], 'reason': 'Bukti uji sintetis'}
    else:
        path = f"/shifts/{fixture['shift']}/close"
        form = {'_token': token, '_method': 'PATCH', 'closing_cash': '100000.00'}
    req = urllib.request.Request(origin + path, method='POST',
                                 data=urllib.parse.urlencode(form).encode(),
                                 headers={'Accept': 'application/json'})
    begun.set()
    try:
        with opener.open(req, timeout=30) as response:
            response.read()
            return response.status
    except urllib.error.HTTPError as error:
        body = error.read()
        if error.code >= 500:
            raise RuntimeError(f'{action} HTTP {error.code}: {body[:400]!r}') from error
        return error.code


def filter_waiters(rows, shift, blocker, connections):
    found = {}
    for row in rows:
        if row['lock_data'] != str(shift) or int(row['blocker']) != blocker:
            continue
        connection = int(row['connection'])
        for action, expected in connections.items():
            if connection != expected:
                continue
            thread = int(row['thread'])
            if action in found and found[action] != thread:
                raise AssertionError(f'Multiple threads claim the {action} connection.')
            found[action] = thread
    if len(found) != len(set(found.values())):
        raise AssertionError('Two requests share a database thread.')
    return found


def request_connection(action, fixture, server_port, future=None):
    marker = SIGNALS / f'request-{action}'
    deadline = time.monotonic() + 10
    while time.monotonic() < deadline:
        if marker.is_file():
            data = json.loads(marker.read_text(encoding='utf-8'))
            if data['shift'] != fixture['shift'] or data['server_port'] != server_port:
                raise AssertionError(f'The {action} request marker points to a different fixture or server.')
            return int(data['connection'])
        if future is not None and future.done():
            raise AssertionError(f'The {action} request ended before recording a connection: {future.result()}')
        time.sleep(0.04)
    raise AssertionError(f'The {action} request never recorded its database connection.')


def wait_for(connections, shift, blocker, earlier=None):
    deadline = time.monotonic() + 14
    found = {}
    while time.monotonic() < deadline:
        rows = json.loads(helper('waiters'))
        found = filter_waiters(rows, shift, blocker, connections)
        if len(found) == len(connections):
            if earlier and any(found.get(action) != thread for action, thread in earlier.items()):
                raise AssertionError('The first request stopped waiting before the second reached the shift.')
            return found
        time.sleep(0.08)
    raise AssertionError(f'Expected waiter connections from {connections}; saw {found}')


def scenario(first, ports):
    fixture_created = False
    signal_created = False
    holder = None
    try:
        helper('setup')
        fixture_created = True
        fixture = json.loads(FIXTURE.read_text(encoding='utf-8'))
        contexts = {'close': login(ports[0], fixture['cashier_username'], fixture['password']),
                    'assign': login(ports[1], fixture['owner_username'], fixture['password'])}
        second = 'close' if first == 'assign' else 'assign'
        if SIGNALS.exists():
            raise RuntimeError('An older signal directory has not been cleared.')
        SIGNALS.mkdir()
        signal_created = True
        holder = subprocess.Popen(['php', str(HELPER), 'hold'], cwd=REPO, env=ENV,
                                  stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
        deadline = time.monotonic() + 10
        while not (SIGNALS / 'ready').exists() and time.monotonic() < deadline:
            if holder.poll() is not None:
                raise RuntimeError('The test shift lock holder exited.')
            time.sleep(0.04)
        if not (SIGNALS / 'ready').exists():
            raise RuntimeError('The test shift was not locked.')
        blocker = int((SIGNALS / 'ready').read_text(encoding='ascii'))
        action_ports = {'close': ports[0], 'assign': ports[1]}
        with concurrent.futures.ThreadPoolExecutor(max_workers=2) as pool:
            try:
                first_begun, second_begun = threading.Event(), threading.Event()
                earlier = pool.submit(send, contexts[first], first, fixture, first_begun)
                if not first_begun.wait(timeout=5):
                    raise RuntimeError('First HTTP request did not start.')
                if earlier.done():
                    raise AssertionError(f'First request ended before locking shift: {earlier.result()}')
                connections = {first: request_connection(first, fixture, action_ports[first], earlier)}
                first_waiters = wait_for(connections, fixture['shift'], blocker)
                if earlier.done():
                    raise AssertionError('First request completed while the shift was held.')
                later = pool.submit(send, contexts[second], second, fixture, second_begun)
                if not second_begun.wait(timeout=5):
                    raise RuntimeError('Second HTTP request did not start.')
                connections[second] = request_connection(second, fixture, action_ports[second], later)
                if connections[first] == connections[second]:
                    raise AssertionError('Both requests share one database connection.')
                wait_for(connections, fixture['shift'], blocker, first_waiters)
                if earlier.done() or later.done():
                    raise AssertionError('A request completed before the shift was released.')
                (SIGNALS / 'release').write_text('commit', encoding='ascii')
                holder.wait(timeout=12)
                if holder.returncode:
                    raise RuntimeError('The test shift lock holder failed.')
                results = [earlier.result(timeout=35), later.result(timeout=35)]
            finally:
                if holder.poll() is None:
                    (SIGNALS / 'release').write_text('commit', encoding='ascii')
                    try:
                        holder.wait(timeout=5)
                    except subprocess.TimeoutExpired:
                        holder.kill()
                        holder.wait()
        state = json.loads(helper('inspect'))
        if first == 'assign':
            expected = ([200, 200], '124000.00', '-24000.00', fixture['shift'], 'assigned',
                        ['payment.reconciled', 'shift.closed'])
        else:
            expected = ([200, 422], '100000.00', '0.00', None, 'unallocated', ['shift.closed'])
        actual = (results, state['expected'], state['difference'], state['payment_shift'],
                  state['reconciliation'], state['actions'])
        if state['status'] != 'submitted' or actual != expected:
            raise AssertionError(f'{first}: expected {expected!r}, got status={state["status"]!r} {actual!r}')
        print(f'{first} first: HTTP {results}; expected {state["expected"]}; audits {state["actions"]}', flush=True)
    finally:
        if holder is not None and holder.poll() is None:
            (SIGNALS / 'release').write_text('commit', encoding='ascii')
            try:
                holder.wait(timeout=5)
            except subprocess.TimeoutExpired:
                holder.kill()
                holder.wait()
        if signal_created:
            for item in SIGNALS.iterdir():
                item.unlink()
            SIGNALS.rmdir()
        if fixture_created:
            helper('cleanup')


def main():
    helper('check')
    if FIXTURE.exists() or SIGNALS.exists():
        raise RuntimeError('Prior fixture/signals exist; inspect them before retrying.')
    ports = (available_port(), available_port())
    if ports[0] == ports[1]:
        raise RuntimeError('Could not reserve distinct local HTTP ports.')
    servers = []
    try:
        for port in ports:
            servers.append(start_server(port))
        for first in ('assign', 'close'):
            scenario(first, ports)
    finally:
        for server in servers:
            stop_server(server)


if __name__ == '__main__':
    main()
