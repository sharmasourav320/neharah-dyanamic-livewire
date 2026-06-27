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
        Schema::create('section_styles', function (Blueprint $table) {
    $table->id();

    $table->string('section_name')->unique();

    $table->string('background_type')->default('color');
    // color | image

    $table->string('background_color')->nullable();

    $table->string('background_image')->nullable();

    $table->string('text_color')->nullable();

    $table->boolean('status')->default(1);

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_styles');
    }
};
