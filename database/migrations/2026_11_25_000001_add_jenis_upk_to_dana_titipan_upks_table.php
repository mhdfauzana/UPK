<?php

declare(strict_types=1);

use App\Enums\JenisUpk;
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
        Schema::table('dana_titipan_upks', function (Blueprint $table) {
            $table->string('jenis_upk')->default(JenisUpk::HartaLainnya->value)->after('nomor_register')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dana_titipan_upks', function (Blueprint $table) {
            $table->dropIndex(['jenis_upk']);
            $table->dropColumn('jenis_upk');
        });
    }
};
