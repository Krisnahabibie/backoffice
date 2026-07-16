<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengeluarans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('kategori');
            $table->decimal('nominal', 12, 2)->default(0);
            $table->text('keterangan')->nullable();

            $table->foreignId('karyawan_id')
                ->nullable()
                ->constrained('karyawans')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('tanggal');
            $table->index('kategori');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengeluarans');
    }
};