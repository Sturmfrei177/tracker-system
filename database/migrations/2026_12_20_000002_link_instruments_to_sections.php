<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Replaces the section text on each instrument with a link to the sections table.
    public function up(): void
    {
        // 1. Add the link. It starts empty because existing instruments have no section_id yet.
        Schema::table('instruments', function (Blueprint $table) {
            $table->foreignId('section_id')->nullable()->constrained()->restrictOnDelete();
        });

        // 2. Make one section for each name already in use, then link its instruments.
        foreach (DB::table('instruments')->distinct()->pluck('section') as $name) {
            $id = DB::table('sections')->insertGetId([
                'name' => $name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('instruments')->where('section', $name)->update(['section_id' => $id]);
        }

        // 3. Every instrument has a link now, so require it and remove the old text.
        Schema::table('instruments', function (Blueprint $table) {
            $table->foreignId('section_id')->nullable(false)->change();
            $table->dropColumn('section');
        });
    }

    public function down(): void
    {
        Schema::table('instruments', function (Blueprint $table) {
            $table->string('section', 50)->default('');
        });

        foreach (DB::table('sections')->get() as $section) {
            DB::table('instruments')->where('section_id', $section->id)->update(['section' => $section->name]);
        }

        Schema::table('instruments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('section_id');
        });
    }
};
