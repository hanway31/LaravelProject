<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Замінюємо поле image на images (JSON), якщо image існує
            if (Schema::hasColumn('products', 'image')) {
                $table->dropColumn('image');
                $table->json('images')->nullable()->after('description');
            }
            // Модифікуємо поле stock, додаємо значення за замовчуванням
            if (Schema::hasColumn('products', 'stock')) {
                $table->unsignedInteger('stock')->default(0)->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'images')) {
                $table->dropColumn('images');
                $table->string('image')->nullable()->after('description');
            }
            if (Schema::hasColumn('products', 'stock')) {
                $table->unsignedInteger('stock')->nullable()->change();
            }
        });
    }
};
