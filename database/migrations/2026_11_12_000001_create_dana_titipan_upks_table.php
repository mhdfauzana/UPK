<?php

declare(strict_types=1);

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
        Schema::create('dana_titipan_upks', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_register')->unique();
            $table->string('nama_subjek_hukum');
            $table->string('asal_perolehan');
            $table->decimal('nominal', 18, 2);
            $table->date('tanggal_perolehan');
            $table->string('dasar_hukum');
            $table->date('batas_daluwarsa');
            $table->string('status')->default('tersimpan'); // tersimpan, dalam_proses, dicairkan, daluwarsa
            $table->foreignId('perkara_id')->nullable()->constrained('perkaras')->nullOnDelete();
            $table->foreignId('sub_buku_kas_upk_id')->nullable()->constrained('sub_buku_kas_upks')->nullOnDelete();
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dana_titipan_upks');
    }
};
