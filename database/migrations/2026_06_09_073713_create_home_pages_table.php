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
        Schema::create('home_pages', function (Blueprint $table) {
              $table->id();

            // Banner
            $table->string('banner_heading')->nullable();
            $table->text('banner_text')->nullable();
            $table->string('banner_design_one')->nullable();
            $table->string('banner_design_two')->nullable();
            $table->string('banner_design_three')->nullable();
            $table->string('banner_arrow_content')->nullable();
            $table->string('banner_arrow_link')->nullable();
            $table->string('banner_button_content')->nullable();

            $table->string('button_inside_image')->nullable();
            $table->string('banner_image')->nullable();

            // About
            $table->string('about_us_heading')->nullable();
            $table->text('about_bottom_content')->nullable();
            $table->longText('about_us_our_mission')->nullable();
            $table->longText('about_us_our_vision')->nullable();

            $table->string('about_image_1')->nullable();
            $table->string('about_image_2')->nullable();
            $table->string('about_background_image')->nullable();

            // Contact
            $table->longText('get_in_touch_content')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_pages');
    }
};
