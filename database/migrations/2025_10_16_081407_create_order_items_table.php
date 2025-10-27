<?php

// Migration cập nhật order_items: php artisan make:migration update_order_items_table
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('order_items', function (Blueprint $table) {
            // Sửa product_id thành unsignedBigInteger nếu là ID sản phẩm
            if (Schema::hasColumn('order_items', 'product_id') && $table->getColumnType('product_id') !== 'bigint unsigned') {
                $table->dropColumn('product_id');
                $table->unsignedBigInteger('product_id')->nullable()->after('order_id');
                $table->foreign('product_id')->references('id')->on('sanpham')->onDelete('set null'); // Giả sử bảng sản phẩm là sanpham
            }
            // Thêm subtotal nếu chưa có
            if (!Schema::hasColumn('order_items', 'subtotal')) {
                $table->integer('subtotal')->default(0)->after('quantity');
            }
            // Đổi price thành decimal cho chính xác
            if (Schema::hasColumn('order_items', 'price')) {
                $table->decimal('price', 10, 2)->change(); // Hoặc integer nếu dùng VND nguyên
            }
        });
    }

    public function down()
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->string('product_id')->change();
            $table->dropColumn('subtotal');
        });
    }
};