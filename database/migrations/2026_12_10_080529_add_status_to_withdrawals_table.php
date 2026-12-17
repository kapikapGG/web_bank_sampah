<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('withdrawals', function (Blueprint $t) {
            // Nullable agar request dari nasabah bisa kosong sebelum diproses petugas
            $t->foreignId('user_id')->nullable()->change();
            $t->string('status')->default('Disetujui')->after('metode'); // Pending | Disetujui | Ditolak
        });
    }

    public function down(): void
    {
        Schema::table('withdrawals', function (Blueprint $t) {
            $t->dropColumn('status');
        });
    }
};