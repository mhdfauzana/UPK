<?php

declare(strict_types=1);

use App\Enums\PerkaraStatus;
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
        Schema::create('debitur_pailits', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('identitas')->nullable(); // Encrypted NIK / NPWP / NIB
            $table->text('alamat')->nullable();
            $table->string('kontak')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('perkaras', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_register_niaga')->unique();
            $table->foreignId('debitur_pailit_id')->constrained('debitur_pailits')->cascadeOnDelete();
            $table->string('pengadilan_niaga');
            $table->date('tanggal_putusan_pailit');
            $table->string('status')->default(PerkaraStatus::Pendaftaran->value);
            $table->foreignId('kurator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('deskripsi')->nullable();
            $table->json('agenda_sidang')->nullable();
            $table->text('pengumuman_resmi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perkaras');
        Schema::dropIfExists('debitur_pailits');
    }
};
