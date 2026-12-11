<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // The profiles that used to be hardcoded, so the site reads the same after migrating.
        $now = now();

        foreach ([
            'social.github' => 'https://github.com/konkazazis',
            'social.linkedin' => 'https://www.linkedin.com/in/konstantinos-kazazis-32a470228/',
        ] as $key => $value) {
            DB::table('settings')->updateOrInsert(['key' => $key], [
                'value' => $value,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('settings')->whereIn('key', ['social.github', 'social.linkedin'])->delete();
    }
};
