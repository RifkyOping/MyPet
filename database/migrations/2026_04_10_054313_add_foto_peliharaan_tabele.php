<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peliharaans', function (Blueprint $table) {
            // Kolom foto berupa string untuk menyimpan nama/path file
            $table->string('foto')->nullable()->after('tinggi');
        });
    }

    public function down(): void
    {
        Schema::table('peliharaans', function (Blueprint $table) {
            $table->dropColumn('foto');
        });
    }
};
