<?php
/**
 * Laravel Hostinger Deployment Helper Script
 * Allows running common artisan tasks via browser when SSH is unavailable.
 */

// Define a secure access key to prevent unauthorized running of database commands
define('SECURE_KEY', 'deploy_bariwala_2026');

if (!isset($_GET['key']) || $_GET['key'] !== SECURE_KEY) {
    header('HTTP/1.0 403 Forbidden');
    echo 'Unauthorized access. Please provide the correct secure key parameter (?key=your_key)';
    exit;
}

// Set script timeout to unlimited for migrations
set_time_limit(0);

// Include composer autoloader and bootstrap Laravel application framework
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Laravel Hostinger Deploy Helper</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #0f172a; color: #e2e8f0; padding: 2rem; margin: 0; }
        .container { max-width: 800px; margin: 0 auto; background: #1e293b; padding: 2rem; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3); border: 1px solid #334155; }
        h1 { color: #10b981; margin-top: 0; font-size: 1.75rem; border-bottom: 2px solid #334155; padding-bottom: 1rem; }
        h2 { font-size: 1.1rem; color: #38bdf8; margin-top: 1.5rem; margin-bottom: 0.5rem; }
        pre { background: #090d16; padding: 1rem; border-radius: 8px; border: 1px solid #1e293b; overflow-x: auto; color: #34d399; font-family: monospace; font-size: 0.85rem; margin: 0; }
        .footer { font-size: 0.75rem; color: #64748b; text-align: center; margin-top: 2rem; }
    </style>
</head>
<body>
<div class='container'>
    <h1>🚀 Banglar Bariwala Deployment Runner</h1>
    <p>Running Laravel Artisan commands for Hostinger Shared Hosting...</p>
";

function run_command($kernel, $command, $parameters = []) {
    echo "<h2>Artisan Command: php artisan {$command}</h2>";
    echo "<pre>";
    try {
        $status = $kernel->call($command, $parameters);
        echo "Status: " . ($status === 0 ? "SUCCESS\n" : "FAILED (code $status)\n");
        echo "Output:\n" . \Illuminate\Support\Facades\Artisan::output();
    } catch (\Exception $e) {
        echo "ERROR Occurred: " . $e->getMessage() . "\n";
        echo "File: " . $e->getFile() . " on line " . $e->getLine() . "\n";
    }
    echo "</pre>";
}

// 1. Run migrations
run_command($kernel, 'migrate', ['--force' => true]);

// 2. Setup the storage symlink
run_command($kernel, 'storage:link');

// 3. Clear existing configurations and route caches to avoid mismatches
run_command($kernel, 'config:clear');
run_command($kernel, 'route:clear');
run_command($kernel, 'view:clear');

// 4. Cache route and view layouts for speed optimization
run_command($kernel, 'config:cache');
run_command($kernel, 'route:cache');
run_command($kernel, 'view:cache');

echo "
    <h2 style='color: #10b981; margin-top: 2rem; border-top: 1px solid #334155; padding-top: 1rem;'>Deployment Complete!</h2>
    <p>Your application caches and database mappings are optimized for production. Please delete or rename this file on your Hostinger dashboard to disable public access.</p>
</div>
<div class='footer'>Laravel Hostinger Deployment Runner &copy; " . date('Y') . "</div>
</body>
</html>";
