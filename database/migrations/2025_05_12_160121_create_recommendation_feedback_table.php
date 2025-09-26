<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecommendationFeedbacksTable extends Migration
{
    public function up()
    {
        Schema::create('recommendation_feedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->boolean('is_useful');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('recommendation_feedbacks');
    }
}
