<?php

declare(strict_types=1);

use App\Enums\HubunganPemohon;
use App\Enums\KlaimStatus;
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
        Schema::create('permohonan_klaims', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_tiket', 32)->unique();
            $table->foreignId('dividen_hak_id')->constrained('dividen_haks')->cascadeOnDelete();
            $table->foreignId('kreditur_id')->constrained('krediturs')->cascadeOnDelete();
            $table->foreignId('perkara_id')->constrained('perkaras')->cascadeOnDelete();

            // Identitas Pemohon
            $table->string('nama_pemohon');
            $table->text('nik_pemohon'); // Encrypted NIK
            $table->string('hubungan_pemohon')->default(HubunganPemohon::DiriSendiri->value);

            // Data Rekening Bank Tujuan
            $table->string('nama_bank');
            $table->text('nomor_rekening'); // Encrypted Nomor Rekening
            $table->string('atas_nama_rekening');
            $table->decimal('nominal_diajukan', 18, 2);

            // Status Multi-Tier Approval
            $table->string('status')->default(KlaimStatus::Diajukan->value)->index();

            // Berkas Dokumen Pendukung
            $table->string('file_ktp')->nullable();
            $table->string('file_kk')->nullable();
            $table->string('file_surat_kuasa')->nullable();
            $table->string('file_putusan')->nullable();
            $table->string('file_buku_rekening')->nullable();

            // Log Audit & Persetujuan Tiap Tier
            $table->text('catatan_verifikator')->nullable();
            $table->foreignId('verifikator_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verifikasi_at')->nullable();

            $table->text('catatan_kurator')->nullable();
            $table->foreignId('kurator_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validasi_kurator_at')->nullable();

            $table->text('catatan_pimpinan')->nullable();
            $table->foreignId('pimpinan_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('persetujuan_pimpinan_at')->nullable();

            $table->text('alasan_penolakan')->nullable();
            $table->foreignId('rejected_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('rejected_at')->nullable();

            // Tier 4: Bendahara / Pencairan Kas
            $table->string('sp2d_nomor')->nullable()->index();
            $table->date('sp2d_tanggal')->nullable();
            $table->foreignId('bendahara_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('dicairkan_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permohonan_klaims');
    }
};
