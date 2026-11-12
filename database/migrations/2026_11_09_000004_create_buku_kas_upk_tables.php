<?php

declare(strict_types=1);

use App\Enums\SubKasStatus;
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
        Schema::create('sub_buku_kas_upks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perkara_id')->unique()->constrained('perkaras')->cascadeOnDelete();
            $table->string('nomor_rekening_virtual')->unique();
            $table->decimal('saldo_tersimpan', 18, 2)->default(0);
            $table->date('tanggal_pembukuan');
            $table->string('status')->default(SubKasStatus::Aktif->value);
            $table->timestamps();
        });

        Schema::create('mutasi_kases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sub_buku_kas_upk_id')->constrained('sub_buku_kas_upks')->cascadeOnDelete();
            $table->foreignId('perkara_id')->constrained('perkaras')->cascadeOnDelete();
            $table->string('jenis_mutasi'); // DEBET / KREDIT
            $table->decimal('nominal', 18, 2);
            $table->decimal('saldo_sebelumnya', 18, 2);
            $table->decimal('saldo_setelahnya', 18, 2);
            $table->text('keterangan');
            $table->string('referensi_voucher')->nullable()->index();
            $table->foreignId('recorded_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutasi_kases');
        Schema::dropIfExists('sub_buku_kas_upks');
    }
};
