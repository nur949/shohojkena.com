<?php
// Cache + Settings cleaner
// Access: https://shohojkena.com/clearcache.php?token=sk_clear_2026

$token = $_GET['token'] ?? '';
if ($token !== 'sk_clear_2026') { die('Unauthorized'); }

header('Content-Type: text/plain; charset=utf-8');

$host = '127.0.0.1';
$db = 'shohojkena_db';
$user = 'shohojkena_user';
$pass = 'ShohojKena2026!';

try {
 $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
 $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

 // 1. Clear all cache
 $deleted = $pdo->exec("DELETE FROM cache");
 echo "Cache table cleared: $deleted rows deleted\n";

 // 2. Clear cache_locks
 $deleted2 = $pdo->exec("DELETE FROM cache_locks");
 echo "Cache locks cleared: $deleted2 rows deleted\n";

 // 3. Show current site_name in settings
 echo "\n--- Current Settings ---\n";
 $stmt = $pdo->query("SELECT `key`, `value` FROM settings WHERE `key` IN ('site_name', 'site_tagline', 'site_email', 'footer_text') LIMIT 20");
 $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
 foreach ($rows as $row) {
 echo $row['key'] . " = " . $row['value'] . "\n";
 }

 // 4. Force update site_name to ShohojKena
 $action = $_GET['action'] ?? '';
 if ($action === 'fix') {
 $stmt = $pdo->prepare("UPDATE settings SET `value` = ? WHERE `key` = 'site_name'");
 $stmt->execute(['ShohojKena']);
 echo "\nForce updated site_name to: ShohojKena\n";
 echo "Rows affected: " . $stmt->rowCount() . "\n";

 // Also update email/footer
 $pdo->prepare("UPDATE settings SET `value` = ? WHERE `key` = 'site_email'")->execute(['support@shohojkena.com']);
 $pdo->prepare("UPDATE settings SET `value` = ? WHERE `key` = 'footer_text'")->execute(['© ' . date('Y') . ' ShohojKena. All rights reserved.']);
 echo "Email and footer also updated!\n";
 }

 echo "\nDone!";

} catch (Exception $e) {
 echo "Error: " . $e->getMessage();
}
