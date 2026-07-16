<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->unsignedInteger('jumlah_porsi_terjual')->default(0);
            $table->decimal('total_pemasukan', 12, 2)->default(0);
            $table->text('catatan')->nullable();

            $table->foreignId('karyawan_id')
                ->nullable()
                ->constrained('karyawans')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};