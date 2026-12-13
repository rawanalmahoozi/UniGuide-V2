<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The review queue. When a university representative edits something,
 * the edit is stored here as "pending" instead of changing the live data.
 * An admin then approves (the change is applied) or rejects it (with a note).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('change_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();       // who submitted
            $table->foreignId('university_id')->constrained()->cascadeOnDelete(); // which university it belongs to
            $table->string('subject_type');                 // University | College | Major
            $table->unsignedBigInteger('subject_id')->nullable(); // null when creating something new
            $table->string('action');                       // create | update | delete
            $table->json('payload')->nullable();            // the proposed values
            $table->json('original')->nullable();           // values at the time of submission (for the comparison view)
            $table->string('status')->default('pending');   // pending | approved | rejected
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('review_note')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('change_requests');
    }
};
