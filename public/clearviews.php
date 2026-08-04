<?php
// Delete compiled views & clear framework cache
$token = $_GET['token'] ?? '';
if ($token !== 'sk_clear_2026') { die('Unauthorized'); }

header('Content-Type: text/plain; charset=utf-8');

$root = dirname(__DIR__);
$deleted = 0;

// 1. Delete all compiled view cache files
$viewsDir = $root . '/storage/framework/views';
if (is_dir($viewsDir)) {
 foreach (glob($viewsDir . '/*.php') as $file) {
 unlink($file);
 $deleted++;
 }
 echo "Deleted $deleted compiled view files from storage/framework/views/\n";
} else {
 echo "Views dir not found: $viewsDir\n";
}

// 2. Delete framework cache files
$cacheDir = $root . '/storage/framework/cache/data';
$cacheDeleted = 0;
if (is_dir($cacheDir)) {
 $rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($cacheDir));
 foreach ($rii as $file) {
 if ($file->isFile()) {
 unlink($file->getPathname());
 $cacheDeleted++;
 }
 }
 echo "Deleted $cacheDeleted file-based cache files\n";
}

// 3. Check if header.blade.php on server has Glamer
$headerPath = $root . '/resources/views/components/header.blade.php';
if (file_exists($headerPath)) {
 $content = file_get_contents($headerPath);
 if (strpos($content, 'Glamer') !== false) {
 echo "\nWARNING: header.blade.php still has 'Glamer'!\n";
 // Auto-fix it
 $fixed = str_replace("'Glamer'", "'ShohojKena'", $content);
 $fixed = str_replace('"Glamer"', '"ShohojKena"', $fixed);
 file_put_contents($headerPath, $fixed);
 echo "Fixed header.blade.php!\n";
 } else {
 echo "\nheader.blade.php: No Glamer found - OK\n";
 }
}

// 4. Scan ALL blade files for Glamer
echo "\n--- Scanning all blade files for Glamer ---\n";
$viewsRoot = $root . '/resources/views';
$fixedFiles = 0;
$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($viewsRoot));
foreach ($rii as $file) {
 if ($file->isFile() && pathinfo($file, PATHINFO_EXTENSION) === 'php') {
 $content = file_get_contents($file->getPathname());
 if (stripos($content, 'Glamer') !== false) {
 $fixed = str_replace("'Glamer'", "'ShohojKena'", $content);
 $fixed = str_replace('"Glamer"', '"ShohojKena"', $fixed);
 $fixed = str_replace('>Glamer<', '>ShohojKena<', $fixed);
 file_put_contents($file->getPathname(), $fixed);
 echo "Fixed: " . basename($file->getPathname()) . "\n";
 $fixedFiles++;
 }
 }
}
echo "Total blade files fixed: $fixedFiles\n";

echo "\nAll done! Please refresh the homepage now.";
