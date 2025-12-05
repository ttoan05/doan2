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
            // Thêm cột 'name' nếu chưa có (string, nullable để lưu tên sản phẩm)
            if (!Schema::hasColumn('order_items', 'name')) {
                $table->string('name', 255)->nullable()->after('product_id');
            }

            // Thêm cột 'size' nếu chưa có (string, nullable cho size từ chi tiết sản phẩm)
            if (!Schema::hasColumn('order_items', 'size')) {
                $table->string('size', 50)->nullable()->after('name');
            }

            // Thêm cột 'color' nếu chưa có (string, nullable cho màu từ chi tiết sản phẩm)
            if (!Schema::hasColumn('order_items', 'color')) {
                $table->string('color', 100)->nullable()->after('size');
            }

            // Sửa 'product_id' thành unsignedBigInteger nếu là ID sản phẩm (foreign key đến sanpham.id)
            if (Schema::hasColumn('order_items', 'product_id')) {
                $table->dropForeign(['product_id']);  // Bỏ foreign cũ nếu có
                $table->dropColumn('product_id');
            }
            $table->unsignedBigInteger('product_id')->nullable()->after('order_id');
            $table->foreign('product_id')->references('id')->on('sanpham')->onDelete('set null');  // Foreign key đến bảng sanpham

            // Thêm 'subtotal' nếu chưa có (decimal cho tạm tính, mặc định 0)
            if (!Schema::hasColumn('order_items', 'subtotal')) {
                $table->decimal('subtotal', 10, 2)->default(0)->after('quantity');
            }

            // Đổi 'price' thành decimal cho chính xác (10,2 cho VND)
            if (Schema::hasColumn('order_items', 'price')) {
                $table->decimal('price', 10, 2)->change();
            } else {
                $table->decimal('price', 10, 2)->default(0)->after('name');
            }

            // Thêm index cho product_id để query nhanh hơn
            $table->index('product_id');
        });
    }

    public function down()
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['product_id']);  // Bỏ foreign key
            $table->dropIndex(['product_id']);  // Bỏ index nếu có
            $table->dropColumn(['name', 'size', 'color', 'subtotal']);  // Bỏ cột mới thêm
            // Khôi phục product_id cũ nếu cần (giả sử string hoặc integer trước)
            $table->string('product_id')->nullable()->after('order_id');  // Hoặc integer tùy schema cũ
            // Khôi phục price nếu cần
            $table->integer('price')->change();  // Giả sử trước là integer
        });
    }
};