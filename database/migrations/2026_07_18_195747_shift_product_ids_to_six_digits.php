<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
 /**
 * Run the migrations.
 */
 public function up(): void
 {
 DB::statement('PRAGMA foreign_keys = OFF;');

 DB::transaction(function () {
 // Only shift if IDs are less than 100000 to prevent double-shifting
 $maxId = DB::table('products')->max('id');
 if ($maxId && $maxId < 100000) {
 // Update related tables first
 DB::statement('UPDATE product_images SET product_id = product_id + 100000;');
 DB::statement('UPDATE carts SET product_id = product_id + 100000;');
 DB::statement('UPDATE wishlists SET product_id = product_id + 100000;');
 DB::statement('UPDATE order_items SET product_id = product_id + 100000;');
 DB::statement('UPDATE reviews SET product_id = product_id + 100000;');
 DB::statement('UPDATE landing_pages SET product_id = product_id + 100000 WHERE product_id IS NOT NULL;');

 // Update products table
 DB::statement('UPDATE products SET id = id + 100000;');

 // Update SQLite sequence auto-increment
 DB::statement("UPDATE sqlite_sequence SET seq = (SELECT MAX(id) FROM products) WHERE name = 'products';");
 }
 });

 DB::statement('PRAGMA foreign_keys = ON;');
 }

 /**
 * Reverse the migrations.
 */
 public function down(): void
 {
 DB::statement('PRAGMA foreign_keys = OFF;');

 DB::transaction(function () {
 $minId = DB::table('products')->min('id');
 if ($minId && $minId >= 100000) {
 // Shift back products table
 DB::statement('UPDATE products SET id = id - 100000;');

 // Shift back related tables
 DB::statement('UPDATE product_images SET product_id = product_id - 100000;');
 DB::statement('UPDATE carts SET product_id = product_id - 100000;');
 DB::statement('UPDATE wishlists SET product_id = product_id - 100000;');
 DB::statement('UPDATE order_items SET product_id = product_id - 100000;');
 DB::statement('UPDATE reviews SET product_id = product_id - 100000;');
 DB::statement('UPDATE landing_pages SET product_id = product_id - 100000 WHERE product_id IS NOT NULL;');

 // Update SQLite sequence auto-increment
 DB::statement("UPDATE sqlite_sequence SET seq = (SELECT MAX(id) FROM products) WHERE name = 'products';");
 }
 });

 DB::statement('PRAGMA foreign_keys = ON;');
 }
};
