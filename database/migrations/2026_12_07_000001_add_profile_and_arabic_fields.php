<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Adds the fields the redesigned site needs:
 * - universities: a URL slug (instead of looking them up by full name),
 *   public/private type (was hardcoded in UniController), website,
 *   "last verified" date, and optional Arabic versions of the text fields.
 * - colleges / majors / scholarships: optional Arabic name/description.
 * - scholarships: provider, official link and an active flag.
 *
 * Arabic columns are nullable: when empty, the site falls back to English.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique();
            $table->string('type')->default('private'); // public | private
            $table->string('website')->nullable();
            $table->string('name_ar')->nullable();
            $table->text('overview_ar')->nullable();
            $table->text('requirements_ar')->nullable();
            $table->text('fees_ar')->nullable();
            $table->text('scholarships_ar')->nullable();
            $table->timestamp('verified_at')->nullable();
        });

        Schema::table('colleges', function (Blueprint $table) {
            $table->string('name_ar')->nullable();
        });

        Schema::table('majors', function (Blueprint $table) {
            $table->string('name_ar')->nullable();
            $table->text('description_ar')->nullable();
        });

        Schema::table('scholarships', function (Blueprint $table) {
            $table->string('name_ar')->nullable();
            $table->text('description_ar')->nullable();
            $table->string('provider')->nullable();
            $table->string('website')->nullable();
            $table->boolean('is_active')->default(true);
        });

        // Fill slug + type for universities that already exist.
        // These three were listed as public in the old hardcoded homepage.
        $public = ['University of Bahrain', 'Bahrain Polytechnic', 'Arabian Gulf University'];
        foreach (DB::table('universities')->get() as $uni) {
            DB::table('universities')->where('id', $uni->id)->update([
                'slug' => Str::slug($uni->name),
                'type' => in_array($uni->name, $public) ? 'public' : 'private',
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'type', 'website', 'name_ar', 'overview_ar',
                'requirements_ar', 'fees_ar', 'scholarships_ar', 'verified_at']);
        });
        Schema::table('colleges', fn (Blueprint $t) => $t->dropColumn('name_ar'));
        Schema::table('majors', fn (Blueprint $t) => $t->dropColumn(['name_ar', 'description_ar']));
        Schema::table('scholarships', fn (Blueprint $t) => $t->dropColumn(
            ['name_ar', 'description_ar', 'provider', 'website', 'is_active']));
    }
};
