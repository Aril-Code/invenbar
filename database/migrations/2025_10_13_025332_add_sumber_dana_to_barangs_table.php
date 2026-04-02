<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('barangs', function (Blueprint $table) {
        $table->enum('sumber_dana', ['Pemerintah', 'Swalayan', 'Donatur'])
              ->default('Pemerintah')
              ->after('kondisi');
    });
}

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn('sumber_dana');
        });
    }
};