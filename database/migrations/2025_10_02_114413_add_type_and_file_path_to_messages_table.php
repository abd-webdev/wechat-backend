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
         Schema::table('messages', function (Blueprint $table) {
            $table->string('type')->default('text'); // text, audio, video, image
            $table->string('file_path')->nullable(); // file storage path
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down() {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn(['type', 'file_path']);
        });
    }
};
