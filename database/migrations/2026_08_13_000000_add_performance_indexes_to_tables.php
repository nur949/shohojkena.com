<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Products Indexes
        Schema::table('products', function (Blueprint $table) {
            $table->index('category_id', 'products_category_id_idx');
            $table->index('brand_id', 'products_brand_id_idx');
            $table->index('sub_category_id', 'products_sub_category_id_idx');
            $table->index('price', 'products_price_idx');
            $table->index('discount_price', 'products_discount_price_idx');
            $table->index('created_at', 'products_created_at_idx');
            $table->index(['status', 'is_featured'], 'products_status_featured_idx');
            $table->index(['status', 'is_new_arrival'], 'products_status_new_arrival_idx');
            $table->index(['status', 'is_best_selling'], 'products_status_best_selling_idx');
        });

        // 2. Product Images Indexes
        Schema::table('product_images', function (Blueprint $table) {
            $table->index(['product_id', 'is_primary'], 'product_images_prod_primary_idx');
        });

        // 3. Reviews Indexes
        Schema::table('reviews', function (Blueprint $table) {
            $table->index(['product_id', 'status'], 'reviews_prod_status_idx');
        });

        // 4. SubCategories Indexes
        Schema::table('sub_categories', function (Blueprint $table) {
            $table->index(['category_id', 'status'], 'sub_categories_cat_status_idx');
        });

        // 5. Orders & Order Items Indexes
        Schema::table('orders', function (Blueprint $table) {
            $table->index('user_id', 'orders_user_id_idx');
            $table->index('status', 'orders_status_idx');
            $table->index('created_at', 'orders_created_at_idx');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->index('order_id', 'order_items_order_id_idx');
            $table->index('product_id', 'order_items_product_id_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_category_id_idx');
            $table->dropIndex('products_brand_id_idx');
            $table->dropIndex('products_sub_category_id_idx');
            $table->dropIndex('products_price_idx');
            $table->dropIndex('products_discount_price_idx');
            $table->dropIndex('products_created_at_idx');
            $table->dropIndex('products_status_featured_idx');
            $table->dropIndex('products_status_new_arrival_idx');
            $table->dropIndex('products_status_best_selling_idx');
        });

        Schema::table('product_images', function (Blueprint $table) {
            $table->dropIndex('product_images_prod_primary_idx');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropIndex('reviews_prod_status_idx');
        });

        Schema::table('sub_categories', function (Blueprint $table) {
            $table->dropIndex('sub_categories_cat_status_idx');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_user_id_idx');
            $table->dropIndex('orders_status_idx');
            $table->dropIndex('orders_created_at_idx');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropIndex('order_items_order_id_idx');
            $table->dropIndex('order_items_product_id_idx');
        });
    }
};
