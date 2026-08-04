<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
set_time_limit(0);

header('Content-Type: text/plain; charset=utf-8');

echo "========================================================\n";
echo " SHOHOJKENA PHPUNIT TEST SUITE RUNNER \n";
echo "========================================================\n\n";

require __DIR__.'/../vendor/autoload.php';

// Set up server environment variables for testing
$_ENV['APP_ENV'] = 'testing';
$_ENV['DB_CONNECTION'] = 'sqlite';
$_ENV['DB_DATABASE'] = ':memory:';

// Bootstrap Laravel
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Simulate argv arguments for PHPUnit execution
$_SERVER['argv'] = [
 'vendor/bin/phpunit',
 '--configuration',
 __DIR__.'/../phpunit.xml',
 '--colors=never'
];

use PHPUnit\TextUI\Application;

try {
 $application = new Application();
 // Run PHPUnit
 $application->run($_SERVER['argv']);
} catch (\Exception $e) {
 echo "ERROR RUNNING PHPUNIT: " . $e->getMessage() . "\n";
 echo $e->getTraceAsString() . "\n";
}
?>
