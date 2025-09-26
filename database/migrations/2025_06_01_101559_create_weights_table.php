<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWeightsTable extends Migration
{
    public function up()
    {
        Schema::create('weights', function (Blueprint $table) {
            $table->id();
            $table->string('factor')->unique(); // Назва фактора (category, price, popularity, history)
            $table->float('weight')->default(0.3); // Вага, за замовчуванням 0.3
            $table->timestamps();
        });

        // Додаємо початкові записи
        DB::table('weights')->insert([
            ['factor' => 'category', 'weight' => 0.3],
            ['factor' => 'price', 'weight' => 0.3],
            ['factor' => 'popularity', 'weight' => 0.3],
            ['factor' => 'history', 'weight' => 0.3],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('weights');
    }
}
