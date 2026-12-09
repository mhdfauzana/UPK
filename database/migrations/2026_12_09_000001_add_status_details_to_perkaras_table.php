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
            $table->text('catatan_status')->nullable();
            $table->timestamp('status_diperbarui_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('perkaras', function (Blueprint $table): void {
            $table->dropColumn(['catatan_status', 'status_diperbarui_pada']);
        });
    }
};
