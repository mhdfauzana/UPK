<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('perkaras', function (Blueprint $table): void {
            $table->json('aset_lelang')->nullable()->after('agenda_sidang');
        });

        Schema::table('daftar_tagihans', function (Blueprint $table): void {
            $table->string('repo_dokumen')->nullable()->after('catatan_kurator');
        });
    }

    public function down(): void
    {
        Schema::table('perkaras', function (Blueprint $table): void {
            $table->dropColumn('aset_lelang');
        });

        Schema::table('daftar_tagihans', function (Blueprint $table): void {
            $table->dropColumn('repo_dokumen');
        });
    }
};
