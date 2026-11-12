<?php

declare(strict_types=1);

use App\Enums\JenisKreditur;
use App\Enums\TagihanStatus;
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
        Schema::create('krediturs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perkara_id')->constrained('perkaras')->cascadeOnDelete();
            $table->string('nama');
            $table->text('nik_npwp'); // Encrypted NIK / NPWP (AES-256)
            $table->string('nik_npwp_hash', 64)->index(); // SHA-256 hash for secure deterministic lookup
            $table->text('alamat')->nullable();
            $table->string('telepon')->nullable();
            $table->string('email')->nullable();
            $table->timestamps();
        });

        Schema::create('daftar_tagihans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kreditur_id')->constrained('krediturs')->cascadeOnDelete();
            $table->foreignId('perkara_id')->constrained('perkaras')->cascadeOnDelete();
            $table->string('jenis_kreditur')->default(JenisKreditur::Konkuren->value);
            $table->decimal('nominal_tagihan', 18, 2);
            $table->decimal('nominal_diakui', 18, 2)->default(0);
            $table->decimal('nominal_dibantah', 18, 2)->default(0);
            $table->string('status')->default(TagihanStatus::Diajukan->value);
            $table->text('catatan_kurator')->nullable();
            $table->timestamps();
        });

        Schema::create('dividen_haks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daftar_tagihan_id')->constrained('daftar_tagihans')->cascadeOnDelete();
            $table->foreignId('kreditur_id')->constrained('krediturs')->cascadeOnDelete();
            $table->foreignId('perkara_id')->constrained('perkaras')->cascadeOnDelete();
            $table->unsignedInteger('tahap_pembagian')->default(1);
            $table->decimal('nominal_dividen', 18, 2);
            $table->boolean('is_claimed')->default(false)->index();
            $table->date('tanggal_penetapan');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dividen_haks');
        Schema::dropIfExists('daftar_tagihans');
        Schema::dropIfExists('krediturs');
    }
};
