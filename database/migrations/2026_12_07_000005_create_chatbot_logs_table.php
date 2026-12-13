<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Stores chatbot questions and which part of the bot answered them,
 * so the insights page can show questions the database could not answer.
 * No personal data is stored.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chatbot_logs', function (Blueprint $table) {
            $table->id();
            $table->string('message', 500);
            $table->string('handled_by'); // greeting, quiz, compare, explain, university_majors, major_universities, ai, failed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chatbot_logs');
    }
};
