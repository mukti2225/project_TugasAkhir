<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ptns', function (Blueprint $table) {
            $table->string('tahun_lulus', 10)->nullable()->after('universitas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ptns', function (Blueprint $table) {
            $table->dropColumn('tahun_lulus');
        });
    }
};
