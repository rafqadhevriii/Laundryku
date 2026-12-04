<?php

$publicPath = getcwd();
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');
if ($uri !== '/' && file_exists($publicPath.$uri)) {
    return false;
}

require __DIR__.'/IsolatedPaths.php';
require $publicPath.'/../vendor/autoload.php';
$app = require $publicPath.'/../bootstrap/app.php';
$request = Illuminate\Http\Request::capture();
$action = null;
$recordId = null;
if ($request->getRealMethod() === 'POST' && preg_match('~^shifts/([0-9]+)/close$~D', $request->path(), $matches)) {
    $action = 'close';
    $recordId = (int) $matches[1];
} elseif ($request->getRealMethod() === 'POST' && preg_match('~^owner/payment-reconciliation/([0-9]+)$~D', $request->path(), $matches)) {
    $action = 'assign';
    $recordId = (int) $matches[1];
}
if ($action !== null) {
    $app->instance('request', $request);
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    $kernel->bootstrap();
    $db = Illuminate\Support\Facades\DB::connection();
    $meta = $db->selectOne('SELECT DATABASE() AS db, @@port AS port, @@datadir AS datadir, CONNECTION_ID() AS connection_id');
    $normalize = static fn (string $path): string => rtrim(strtolower(str_replace('\\', '/', $path)), '/');
    $scratch = getenv('LAUNDRYKU_TEST_SCRATCH');
    $expectedDir = getenv('LAUNDRYKU_TEST_DATADIR');
    $fixturePath = getenv('LAUNDRYKU_RACE_FIXTURE');
    $signalDir = getenv('LAUNDRYKU_RACE_SIGNALS');
    if (! $scratch || ! $expectedDir || ! $fixturePath || ! $signalDir
        || ! isIsolatedScratchPath($expectedDir, $scratch)
        || ! isIsolatedScratchPath($fixturePath, $scratch)
        || ! isIsolatedScratchPath($signalDir, $scratch)
        || ! $app->environment('testing') || $db->getDatabaseName() !== 'laundryku_testing'
        || $meta->db !== 'laundryku_testing' || (int) $meta->port !== (int) getenv('DB_PORT')
        || $normalize($meta->datadir) !== $normalize($expectedDir)) {
        throw new RuntimeException('HTTP probe refuses a database or files outside the isolated test environment.');
    }
    if (! is_file($fixturePath) || ! is_dir($signalDir)) {
        throw new RuntimeException('HTTP probe requires an existing synthetic fixture and signal directory.');
    }
    $fixture = json_decode(file_get_contents($fixturePath), true, flags: JSON_THROW_ON_ERROR);
    $business = App\Models\Business::findOrFail($fixture['business']);
    if (! preg_match('/^SR[0-9a-f]{12}$/D', $business->code) || ! str_starts_with($business->name, 'Uji konkurensi ')
        || ($action === 'close' && ($recordId !== (int) $fixture['shift'] || ! App\Models\CashShift::whereKey($recordId)->where('business_id', $business->id)->exists()))
        || ($action === 'assign' && ($recordId !== (int) $fixture['payment'] || ! App\Models\Payment::whereKey($recordId)->whereHas('order', fn ($query) => $query->where('business_id', $business->id))->exists()))) {
        throw new RuntimeException('HTTP probe target is not the synthetic fixture.');
    }
    $path = $signalDir.'/request-'.$action;
    if (file_exists($path)) {
        throw new RuntimeException('A request marker already exists.');
    }
    $marker = json_encode(['shift' => (int) $fixture['shift'], 'connection' => (int) $meta->connection_id, 'server_port' => (int) ($_SERVER['SERVER_PORT'] ?? 0)], JSON_THROW_ON_ERROR);
    if (file_put_contents($path, $marker, LOCK_EX) !== strlen($marker)) {
        throw new RuntimeException('Could not write HTTP request marker.');
    }
}
$app->handleRequest($request);
