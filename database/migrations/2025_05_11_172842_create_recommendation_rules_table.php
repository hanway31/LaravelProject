<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecommendationRulesTable extends Migration
{
    public function up()
    {
        Schema::create('recommendation_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique()->comment('Унікальна назва правила рекомендації');
            $table->enum('type', ['popular', 'similar_users'])->default('popular')->comment('Тип правила: популярні або схожі користувачі');
            $table->json('criteria')->nullable()->comment('JSON з критеріями рекомендації, наприклад, кількість переглядів чи категорія');
            $table->boolean('is_active')->default(true)->comment('Чи активне правило');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('recommendation_rules');
    }
}
