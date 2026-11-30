<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bouquets', function (Blueprint $table) {
            $table->string('share_token', 36)->nullable()->unique();
        });

        DB::table('bouquets')
            ->whereNull('share_token')
            ->orderBy('id')
            ->chunkById(100, function (Collection $bouquets): void {
                foreach ($bouquets as $bouquet) {
                    DB::table('bouquets')
                        ->where('id', $bouquet->id)
                        ->update(['share_token' => (string) Str::uuid()]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bouquets', function (Blueprint $table) {
            $table->dropUnique(['share_token']);
            $table->dropColumn('share_token');
        });
    }
};
