<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Hanya tambahkan kolom saldo jika belum ada di tabel customers
        if (!Schema::hasColumn('customers', 'saldo')) {
            Schema::table('customers', function (Blueprint $t) {
                $t->unsignedBigInteger('saldo')->default(0)->after('telepon');
            });
        }

        // Hanya buat tabel withdrawals jika belum ada
        if (!Schema::hasTable('withdrawals')) {
            Schema::create('withdrawals', function (Blueprint $t) {
                $t->id();
                $t->string('no_penarikan')->unique();
                $t->dateTime('tanggal');
                $t->foreignId('customer_id')->constrained();
                $t->foreignId('user_id')->constrained();
                $t->unsignedBigInteger('nominal');
                $t->string('metode')->default('Tunai');
                $t->string('keterangan')->nullable();
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
        if (Schema::hasColumn('customers', 'saldo')) {
            Schema::table('customers', fn (Blueprint $t) => $t->dropColumn('saldo'));
        }
    }
};