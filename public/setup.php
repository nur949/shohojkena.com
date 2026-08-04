<?php
/**
 * ShohojKena Server Setup Script
 * ================================
 * Runs: DB password update, migrations, seeders
 * DELETE THIS FILE after use!
 */

// Security: simple token check
$token = $_GET['token'] ?? '';
if ($token !== 'sk_setup_2026') {
 die('Unauthorized');
}

$action = $_GET['action'] ?? 'info';

// Project root (one level above public/)
$root = dirname(__DIR__);

header('Content-Type: text/plain; charset=utf-8');

function run($cmd, $root) {
 $output = [];
 $return = 0;
 exec("cd " . escapeshellarg($root) . " && $cmd 2>&1", $output, $return);
 return ['cmd' => $cmd, 'output' => implode("\n", $output), 'exit' => $return];
}

echo "=== ShohojKena Server Setup ===\n";
echo "Root: $root\n";
echo "PHP: " . PHP_VERSION . "\n";
echo "Action: $action\n\n";

if ($action === 'info') {
 // Show PHP info & DB connection test
 echo "--- PHP Extensions ---\n";
 $exts = ['pdo', 'pdo_mysql', 'mbstring', 'openssl', 'tokenizer', 'xml', 'zip'];
 foreach ($exts as $ext) {
 echo "$ext: " . (extension_loaded($ext) ? 'OK' : 'MISSING') . "\n";
 }

 echo "\n--- .env DB Settings ---\n";
 $env = file_get_contents($root . '/.env');
 preg_match('/DB_DATABASE=(.+)/', $env, $m); echo "DB_DATABASE: " . trim($m[1] ?? 'N/A') . "\n";
 preg_match('/DB_USERNAME=(.+)/', $env, $m); echo "DB_USERNAME: " . trim($m[1] ?? 'N/A') . "\n";
 preg_match('/DB_PASSWORD=(.+)/', $env, $m); echo "DB_PASSWORD: " . trim($m[1] ?? 'N/A') . "\n";
 preg_match('/DB_HOST=(.+)/', $env, $m); echo "DB_HOST: " . trim($m[1] ?? 'N/A') . "\n";

 echo "\n--- DB Connection Test ---\n";
 preg_match('/DB_DATABASE=(.+)/', $env, $db);
 preg_match('/DB_USERNAME=(.+)/', $env, $user);
 preg_match('/DB_PASSWORD=(.+)/', $env, $pass);
 preg_match('/DB_HOST=(.+)/', $env, $host);
 try {
 $pdo = new PDO(
 "mysql:host=" . trim($host[1]) . ";dbname=" . trim($db[1]),
 trim($user[1]),
 trim($pass[1])
 );
 echo "Connection: SUCCESS\n";
 $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
 echo "Tables (" . count($tables) . "): " . implode(', ', $tables) . "\n";
 } catch (Exception $e) {
 echo "Connection FAILED: " . $e->getMessage() . "\n";
 }
}

if ($action === 'migrate') {
 echo "--- Running Migrations ---\n";
 $r = run('php artisan migrate --force', $root);
 echo $r['output'] . "\n";
 echo "Exit: " . $r['exit'] . "\n";
}

if ($action === 'seed') {
 echo "--- Running Seeders ---\n";
 $r = run('php artisan db:seed --force', $root);
 echo $r['output'] . "\n";
 echo "Exit: " . $r['exit'] . "\n";
}

if ($action === 'migrate_seed') {
 echo "--- Migrate + Seed ---\n";
 $r1 = run('php artisan migrate --force', $root);
 echo "MIGRATE:\n" . $r1['output'] . "\n";

 $r2 = run('php artisan db:seed --force', $root);
 echo "\nSEED:\n" . $r2['output'] . "\n";
}

if ($action === 'cache_clear') {
 echo "--- Clearing Caches ---\n";
 $cmds = [
 'php artisan cache:clear',
 'php artisan config:clear',
 'php artisan view:clear',
 'php artisan route:clear',
 ];
 foreach ($cmds as $cmd) {
 $r = run($cmd, $root);
 echo "$cmd => " . trim($r['output']) . "\n";
 }
}

if ($action === 'storage_link') {
 echo "--- Storage Link ---\n";
 $r = run('php artisan storage:link', $root);
 echo $r['output'] . "\n";
}

if ($action === 'all') {
 echo "=== FULL SETUP ===\n\n";

 echo "1. Migrate...\n";
 $r = run('php artisan migrate --force', $root);
 echo $r['output'] . "\n\n";

 echo "2. Seed...\n";
 $r = run('php artisan db:seed --force', $root);
 echo $r['output'] . "\n\n";

 echo "3. Storage link...\n";
 $r = run('php artisan storage:link', $root);
 echo $r['output'] . "\n\n";

 echo "4. Cache clear...\n";
 foreach (['cache:clear', 'config:clear', 'view:clear', 'route:clear'] as $cmd) {
 $r = run("php artisan $cmd", $root);
 echo "$cmd: " . trim($r['output']) . "\n";
 }

 echo "\n=== DONE ===\n";
}

if ($action === 'delete_self') {
 $self = __FILE__;
 unlink($self);
 echo "Setup script deleted successfully.\n";
}
