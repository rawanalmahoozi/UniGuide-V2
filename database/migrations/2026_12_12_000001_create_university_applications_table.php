<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sign-up requests from universities.
 * A university (new, or already listed on UniGuide) asks for an account.
 * Nothing is created until an admin approves the request.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('university_applications', function (Blueprint $table) {
            $table->id();
            // Either an existing university...
            $table->foreignId('university_id')->nullable()->constrained()->nullOnDelete();
            // ...or a new one
            $table->string('university_name')->nullable();
            $table->string('type')->nullable(); // public | private
            $table->string('website')->nullable();
            // Contact person (becomes the representative account)
            $table->string('contact_name');
            $table->string('job_title')->nullable();
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('password'); // already hashed
            $table->text('message')->nullable();
            // Review
            $table->string('status')->default('pending'); // pending | approved | rejected
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('review_note')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('university_applications');
    }
};
