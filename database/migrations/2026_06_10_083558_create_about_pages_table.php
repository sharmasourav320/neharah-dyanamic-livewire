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
        Schema::create('about_pages', function (Blueprint $table) {

    $table->id();

    $table->string('heading')->nullable();

    $table->longText('description')->nullable();

    $table->string('image_one')->nullable();

    $table->string('image_two')->nullable();

    $table->string('image_three')->nullable();

    $table->string('button_text')->nullable();

    $table->string('button_link')->nullable();

    $table->string('why_choose_heading')->nullable();

    $table->longText('why_choose_description')->nullable();

    $table->string('why_choose_image')->nullable();

    $table->string('conversion_rate')->nullable();

    $table->string('saved_per_month')->nullable();

    $table->string('projects_completed')->nullable();

    $table->string('satisfied_customers')->nullable();

    $table->string('revenue')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_pages');
    }
};
