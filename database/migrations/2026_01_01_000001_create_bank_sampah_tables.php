<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('kode')->nullable()->unique()->after('id');
            $t->string('phone')->nullable();
            $t->string('role')->default('petugas'); // admin | petugas
        });
        Schema::create('waste_types', function (Blueprint $t) {
            $t->id();
            $t->string('kode')->unique();
            $t->enum('kategori', ['Plastik', 'Kertas', 'Logam', 'Lainnya']);
            $t->string('nama');
            $t->unsignedInteger('harga'); // per kg
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });
        Schema::create('customers', function (Blueprint $t) {
            $t->id();
            $t->string('kode')->unique();
            $t->string('nama');
            $t->string('alamat')->nullable();
            $t->string('telepon')->nullable();
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });
        Schema::create('transactions', function (Blueprint $t) {
            $t->id();
            $t->string('no_transaksi')->unique();
            $t->dateTime('tanggal');
            $t->foreignId('customer_id')->constrained();
            $t->foreignId('user_id')->constrained();
            $t->decimal('total_berat', 10, 2)->default(0);
            $t->unsignedBigInteger('total_nominal')->default(0);
            $t->enum('status', ['Selesai', 'Diproses'])->default('Selesai');
            $t->timestamps();
        });
        Schema::create('transaction_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            $t->foreignId('waste_type_id')->constrained();
            $t->unsignedInteger('harga');
            $t->decimal('berat', 10, 2);
            $t->unsignedBigInteger('subtotal');
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('transaction_items');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('waste_types');
        Schema::table('users', fn (Blueprint $t) => $t->dropUnique(['kode']));
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['kode', 'phone', 'role']));
    }
};
