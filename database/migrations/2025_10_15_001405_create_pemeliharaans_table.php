<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeliharaans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pemeliharaan', 50)->unique();
            
            $table->foreignId('barang_id')
                ->constrained('barangs')
                ->onUpdate('cascade')
                ->onDelete('restrict');
            
            $table->foreignId('user_id')
                ->constrained('users')
                ->onUpdate('cascade')
                ->onDelete('restrict');
            
            $table->date('tanggal_pemeliharaan');
            $table->enum('jenis_pemeliharaan', ['Rutin', 'Perbaikan', 'Pengecekan', 'Pembersihan']);
            $table->text('deskripsi');
            $table->decimal('biaya', 12, 2)->default(0);
            $table->string('teknisi', 150)->nullable();
            $table->enum('status', ['Dijadwalkan', 'Sedang Dikerjakan', 'Selesai', 'Dibatalkan'])->default('Dijadwalkan');
            $table->date('tanggal_selesai')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeliharaans');
    }
};