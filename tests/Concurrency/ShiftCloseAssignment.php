<?php

require __DIR__.'/IsolatedPaths.php';
require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
set_exception_handler(static function (Throwable $error): void {
    $description = $error instanceof RuntimeException ? $error->getMessage() : get_class($error);
    fwrite(STDERR, 'Fixture helper failed: '.$description.PHP_EOL);
    exit(1);
});

$db = Illuminate\Support\Facades\DB::connection();
$meta = $db->selectOne('SELECT DATABASE() AS db, @@port AS port, @@datadir AS datadir');
$normalize = static fn (string $path): string => rtrim(strtolower(str_replace('\\', '/', $path)), '/');
$expectedDir = getenv('LAUNDRYKU_TEST_DATADIR');
$scratch = getenv('LAUNDRYKU_TEST_SCRATCH');
$fixturePath = getenv('LAUNDRYKU_RACE_FIXTURE');
$signalDir = getenv('LAUNDRYKU_RACE_SIGNALS');
if (! $expectedDir || ! $scratch || ! $fixturePath || ! $signalDir
    || ! isIsolatedScratchPath($expectedDir, $scratch)
    || ! isIsolatedScratchPath($fixturePath, $scratch)
    || ! isIsolatedScratchPath($signalDir, $scratch)
    || ! $app->environment('testing')
    || $db->getDatabaseName() !== 'laundryku_testing'
    || $meta->db !== 'laundryku_testing'
    || (int) $meta->port !== (int) getenv('DB_PORT')
    || $normalize($meta->datadir) !== $normalize($expectedDir)) {
    throw new RuntimeException('Refusing to access a database or files outside the isolated test environment.');
}

$action = $argv[1] ?? '';
if ($action === 'check') {
    echo "Isolated test database verified.\n";
} elseif ($action === 'setup') {
    $reservation = @fopen($fixturePath, 'x');
    if ($reservation === false) throw new RuntimeException(file_exists($fixturePath)
        ? 'An earlier fixture has not been cleaned up.'
        : 'Fixture IDs could not be written; rolling back synthetic rows.');
    if (! flock($reservation, LOCK_EX | LOCK_NB)) {
        fclose($reservation);
        throw new RuntimeException('Could not lock the fixture reservation.');
    }
    $suffix = bin2hex(random_bytes(6));
    $password = bin2hex(random_bytes(24));
    try {
        $placeholder = json_encode(['state' => 'creating', 'code' => 'SR'.$suffix], JSON_THROW_ON_ERROR);
        if (fwrite($reservation, $placeholder) !== strlen($placeholder) || ! fflush($reservation)) {
            throw new RuntimeException('Could not write fixture reservation.');
        }
        $db->transaction(function () use ($suffix, $password, $reservation) {
        $business = App\Models\Business::create(['name' => 'Uji konkurensi '.$suffix, 'code' => 'SR'.$suffix]);
        $branch = App\Models\Branch::create(['business_id' => $business->id, 'name' => 'Uji', 'code' => 'A']);
        $cashier = App\Models\User::create(['business_id' => $business->id, 'branch_id' => $branch->id, 'name' => 'Kasir uji', 'username' => 'sc'.$suffix, 'email' => 'sc'.$suffix.'@example.test', 'password' => $password, 'role' => 'cashier', 'is_active' => true]);
        $owner = App\Models\User::create(['business_id' => $business->id, 'branch_id' => null, 'name' => 'Pemilik uji', 'username' => 'so'.$suffix, 'email' => 'so'.$suffix.'@example.test', 'password' => $password, 'role' => 'owner', 'is_active' => true]);
        $customer = App\Models\Customer::create(['business_id' => $business->id, 'branch_id' => $branch->id, 'name' => 'Pelanggan uji']);
        $shift = App\Models\CashShift::create(['business_id' => $business->id, 'branch_id' => $branch->id, 'cashier_id' => $cashier->id, 'opening_cash' => '100000.00', 'opened_at' => now()->subHour(), 'status' => 'open']);
        $order = App\Models\Order::create(['business_id' => $business->id, 'branch_id' => $branch->id, 'customer_id' => $customer->id, 'created_by' => $cashier->id, 'order_number' => 'SR'.$suffix, 'status' => 'ready', 'subtotal' => '24000.00', 'total' => '24000.00']);
        $payment = App\Models\Payment::create(['order_id' => $order->id, 'recorded_by' => $cashier->id, 'confirmed_by' => $owner->id, 'method' => 'cash', 'status' => 'paid', 'amount' => '24000.00', 'paid_at' => now(), 'reconciliation_status' => 'unallocated']);
        $ids = ['business' => $business->id, 'branch' => $branch->id, 'cashier' => $cashier->id, 'owner' => $owner->id, 'customer' => $customer->id, 'shift' => $shift->id, 'order' => $order->id, 'payment' => $payment->id, 'cashier_username' => $cashier->username, 'owner_username' => $owner->username, 'password' => $password];
        $ids['code'] = $business->code;
        $ids['state'] = 'ready';
        $json = json_encode($ids, JSON_THROW_ON_ERROR);
        rewind($reservation);
        if (fwrite($reservation, $json) !== strlen($json) || ! fflush($reservation) || ! ftruncate($reservation, strlen($json))) {
            throw new RuntimeException('Fixture IDs could not be written; rolling back synthetic rows.');
        }
        });
    } catch (Throwable $e) {
        if (! @unlink($fixturePath)) {
            fwrite(STDERR, 'Could not remove failed fixture reservation; manual inspection required.'.PHP_EOL);
        }
        fclose($reservation);
        fwrite(STDERR, "Synthetic fixture setup failed: ".$e->getMessage().PHP_EOL);
        exit(1);
    }
    fclose($reservation);
    echo "Synthetic fixture created.\n";
} else {
    if (! is_file($fixturePath)) throw new RuntimeException('No synthetic fixture to inspect.');
    $fixtureHandle = @fopen($fixturePath, 'r+');
    if ($fixtureHandle === false || ! flock($fixtureHandle, LOCK_EX | LOCK_NB)) {
        throw new RuntimeException('Fixture is in use; refusing to inspect or clean it.');
    }
    $ids = json_decode(stream_get_contents($fixtureHandle), true, flags: JSON_THROW_ON_ERROR);
    if ($action !== 'cleanup') {
        flock($fixtureHandle, LOCK_UN);
        fclose($fixtureHandle);
    }
    if (($ids['state'] ?? null) === 'creating' && $action === 'cleanup'
        && isset($ids['code']) && preg_match('/^SR[0-9a-f]{12}$/D', $ids['code'])
        && ! App\Models\Business::where('code', $ids['code'])->exists()) {
        if (! @unlink($fixturePath)) throw new RuntimeException('Could not remove uncommitted fixture file.');
        fclose($fixtureHandle);
        echo "Uncommitted fixture file removed and verified.\n";
        exit(0);
    }
    if (($ids['state'] ?? null) !== 'ready') throw new RuntimeException('Fixture setup is incomplete; refusing access.');
    $code = $ids['code'] ?? null;
    if (! is_string($code) || ! preg_match('/^SR[0-9a-f]{12}$/D', $code)
        || ! isset($ids['business']) || ! is_int($ids['business'])) {
        throw new RuntimeException('Fixture business identity does not match its synthetic marker.');
    }
    $business = App\Models\Business::find($ids['business']);
    if (! $business && $action === 'cleanup' && ! App\Models\Business::where('code', $code)->exists()) {
        if (! @unlink($fixturePath)) throw new RuntimeException('Could not remove uncommitted fixture file.');
        fclose($fixtureHandle);
        echo "Uncommitted fixture file removed and verified.\n";
        exit(0);
    }
    if (! $business || $business->code !== $code || $business->name !== 'Uji konkurensi '.substr($code, 2)) {
        throw new RuntimeException('Fixture business identity does not match its synthetic marker.');
    }
    $branch = App\Models\Branch::whereKey($ids['branch'])->where('business_id', $business->id)->first();
    $cashier = App\Models\User::whereKey($ids['cashier'])->where('business_id', $business->id)->where('branch_id', $ids['branch'])->where('role', 'cashier')->first();
    $owner = App\Models\User::whereKey($ids['owner'])->where('business_id', $business->id)->where('role', 'owner')->first();
    $customer = App\Models\Customer::whereKey($ids['customer'])->where('business_id', $business->id)->where('branch_id', $ids['branch'])->first();
    $shift = App\Models\CashShift::whereKey($ids['shift'])->where('business_id', $business->id)->where('branch_id', $ids['branch'])->where('cashier_id', $ids['cashier'])->first();
    $order = App\Models\Order::whereKey($ids['order'])->where('business_id', $business->id)->where('branch_id', $ids['branch'])->where('customer_id', $ids['customer'])->where('created_by', $ids['cashier'])->where('order_number', $code)->first();
    $payment = App\Models\Payment::whereKey($ids['payment'])->where('order_id', $ids['order'])->where('recorded_by', $ids['cashier'])->first();
    if (! $branch || ! $cashier || ! $owner || ! $customer || ! $shift || ! $order || ! $payment
        || $cashier->username !== $ids['cashier_username'] || $owner->username !== $ids['owner_username']) {
        throw new RuntimeException('Fixture relations do not belong to the synthetic business.');
    }
    if ($action === 'inspect') {
        $actions = App\Models\AuditLog::where('business_id', $ids['business'])->whereIn('action', ['shift.closed', 'payment.reconciled'])->orderBy('id')->pluck('action')->all();
        echo json_encode(['status' => $shift->status, 'expected' => $shift->expected_cash, 'difference' => $shift->difference, 'payment_shift' => $payment->cash_shift_id, 'reconciliation' => $payment->reconciliation_status, 'actions' => $actions], JSON_THROW_ON_ERROR).PHP_EOL;
    } elseif ($action === 'hold') {
        if (!is_dir($signalDir)) throw new RuntimeException('Signal directory is absent.');
        $db->beginTransaction();
        try {
            $locked = $db->selectOne('SELECT id FROM cash_shifts WHERE id = ? AND business_id = ? FOR UPDATE', [$ids['shift'], $ids['business']]);
            if (!$locked) throw new RuntimeException('The synthetic shift is missing.');
            $holderId = (string) $db->selectOne('SELECT CONNECTION_ID() AS id')->id;
            if (file_put_contents($signalDir.'/ready', $holderId) !== strlen($holderId)) throw new RuntimeException('Could not record shift lock owner.');
            $deadline = microtime(true) + 40;
            while (!is_file($signalDir.'/release') && microtime(true) < $deadline) usleep(50000);
            if (!is_file($signalDir.'/release')) throw new RuntimeException('Timed out waiting for lock release.');
            $db->commit();
            echo "Synthetic shift lock released.\n";
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    } elseif ($action === 'waiters') {
        $credentials = json_decode(file_get_contents(getenv('LAUNDRYKU_TEST_CREDENTIALS')), true, flags: JSON_THROW_ON_ERROR);
        $root = new PDO('mysql:host=127.0.0.1;port='.$credentials['port'].';charset=utf8mb4', 'root', $credentials['root_password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $seen = $root->query('SELECT @@port AS port, @@datadir AS datadir')->fetch(PDO::FETCH_ASSOC);
        if ((int)$seen['port'] !== (int)$meta->port || $normalize($seen['datadir']) !== $normalize($expectedDir)) throw new RuntimeException('The lock monitor did not reach the disposable database.');
        $statement = $root->prepare('SELECT DISTINCT requested.THREAD_ID AS thread, requested.LOCK_DATA AS lock_data, blocking_thread.PROCESSLIST_ID AS blocker, waiting_thread.PROCESSLIST_ID AS connection
            FROM performance_schema.data_lock_waits waits
            JOIN performance_schema.data_locks requested ON requested.ENGINE_LOCK_ID = waits.REQUESTING_ENGINE_LOCK_ID
            JOIN performance_schema.data_locks blocking ON blocking.ENGINE_LOCK_ID = waits.BLOCKING_ENGINE_LOCK_ID
            JOIN performance_schema.threads waiting_thread ON waiting_thread.THREAD_ID = requested.THREAD_ID
            JOIN performance_schema.threads blocking_thread ON blocking_thread.THREAD_ID = blocking.THREAD_ID
            WHERE requested.OBJECT_SCHEMA = ? AND requested.OBJECT_NAME = ? AND requested.INDEX_NAME = ?
            AND requested.LOCK_TYPE = ? AND requested.LOCK_STATUS = ? AND blocking.LOCK_STATUS = ?');
        $statement->execute(['laundryku_testing', 'cash_shifts', 'PRIMARY', 'RECORD', 'WAITING', 'GRANTED']);
        echo json_encode($statement->fetchAll(PDO::FETCH_ASSOC), JSON_THROW_ON_ERROR).PHP_EOL;
    } elseif ($action === 'cleanup') {
        $db->transaction(function () use ($ids) {
            App\Models\AuditLog::where('business_id', $ids['business'])->delete();
            App\Models\PaymentAttempt::where('payment_id', $ids['payment'])->delete();
            App\Models\Payment::whereKey($ids['payment'])->delete();
            App\Models\CashShift::whereKey($ids['shift'])->delete();
            App\Models\Order::whereKey($ids['order'])->delete();
            App\Models\Customer::whereKey($ids['customer'])->delete();
            App\Models\User::whereIn('id', [$ids['cashier'], $ids['owner']])->delete();
            App\Models\Branch::whereKey($ids['branch'])->delete();
            App\Models\Business::whereKey($ids['business'])->delete();
        });
        if (App\Models\Business::whereKey($ids['business'])->exists() || App\Models\Payment::whereKey($ids['payment'])->exists() || App\Models\AuditLog::where('business_id', $ids['business'])->exists()) throw new RuntimeException('Synthetic fixture cleanup failed.');
        if (getenv('LAUNDRYKU_RACE_FORCE_UNLINK_FAILURE') === '1' || ! @unlink($fixturePath)) {
            throw new RuntimeException('Could not remove synthetic fixture file; retry cleanup after inspection.');
        }
        fclose($fixtureHandle);
        echo "Synthetic fixture removed and verified.\n";
    } else {
        throw new RuntimeException('Unknown fixture action.');
    }
}
