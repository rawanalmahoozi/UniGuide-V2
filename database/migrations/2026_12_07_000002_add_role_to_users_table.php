<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Two kinds of staff accounts:
 * - admin: UniGuide reviewer. Edits everything directly and approves submissions.
 * - university: a university representative. Can only edit their own university,
 *   and their edits wait in the review queue until an admin approves them.
 * Students do not need accounts.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('university');
            $table->foreignId('university_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('university_id');
            $table->dropColumn(['role', 'is_active', 'last_login_at']);
        });
    }
};
