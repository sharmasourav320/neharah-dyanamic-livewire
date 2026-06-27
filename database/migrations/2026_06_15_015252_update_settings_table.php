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
         Schema::table('settings', function (Blueprint $table) {

        $table->text('google_tag')->nullable();

        $table->string('footer_logo')->nullable();

        $table->dropColumn([
            'seo_title',
            'seo_keywords',
            'seo_description'
        ]);

    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
