<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bug fix: 2026_05_10_034220 changed `overview` to longText but left out
 * ->nullable(), so on a fresh database a university could not be created
 * without an overview (e.g. when an admin approves a new university sign-up).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->longText('overview')->nullable()->change();
        });
    }

    public function down(): void
    {
        //
    }
};
