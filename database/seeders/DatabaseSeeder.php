<?php
namespace Database\Seeders;
use App\Models\{Customer, Transaction, User, WasteType};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['kode' => 'PETUGAS-2026-001', 'name' => 'Petugas 01', 'email' => 'petugas01@banksampah.id',
            'phone' => '0812-3456-7890', 'role' => 'admin', 'password' => 'password']);
        User::create(['kode' => 'PETUGAS-2026-002', 'name' => 'Petugas 02', 'email' => 'petugas02@banksampah.id',
            'phone' => '0812-0000-0002', 'role' => 'petugas', 'password' => 'password']);

        foreach ([
            ['SMP-001', 'Plastik', 'Botol PET Bening', 3000],
            ['SMP-002', 'Kertas', 'Kertas Kardus / Box', 2000],
            ['SMP-003', 'Logam', 'Besi Siku / Plat', 8000],
            ['SMP-004', 'Logam', 'Kaleng Aluminium', 8000],
        ] as [$k, $c, $n, $h]) {
            WasteType::create(['kode' => $k, 'kategori' => $c, 'nama' => $n, 'harga' => $h]);
        }
        foreach ([['Budi Santoso', 'Jl. Melati No. 5', '0812-3456-7890'], ['Siti Aminah', 'Jl. Mawar No. 2', '0813-1111-2222'],
                  ['Agus Wijaya', 'Jl. Kenanga No. 9', '0857-3333-4444'], ['Dewi Lestari', 'Jl. Anggrek No. 7', '0821-5555-6666']] as $i => [$n, $a, $t]) {
            Customer::create(['kode' => 'NSB-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT), 'nama' => $n, 'alamat' => $a, 'telepon' => $t]);
        }

        // Akun nasabah contoh + beberapa setoran
        $budi = Customer::where('nama', 'Budi Santoso')->first();
        $u = User::create(['kode' => $budi->kode, 'name' => $budi->nama, 'email' => 'budi@banksampah.id',
            'phone' => $budi->telepon, 'role' => 'nasabah', 'password' => 'password']);
        $budi->update(['user_id' => $u->id]);
        $petugas = User::where('role', 'admin')->first();
        foreach ([[now()->subDays(1), [[1, 2.5], [2, 3]]], [now()->subDays(8), [[3, 1.5]]], [now()->subMonth(), [[1, 4]]]] as $i => [$tgl, $rows]) {
            $t = Transaction::create(['no_transaksi' => 'TRX-' . $tgl->format('Ymd') . '-00' . ($i + 1), 'tanggal' => $tgl,
                'customer_id' => $budi->id, 'user_id' => $petugas->id, 'status' => 'Selesai']);
            $b = $n = 0;
            foreach ($rows as [$wid, $kg]) {
                $w = WasteType::find($wid); $sub = (int) round($w->harga * $kg);
                $t->items()->create(['waste_type_id' => $w->id, 'harga' => $w->harga, 'berat' => $kg, 'subtotal' => $sub]);
                $b += $kg; $n += $sub;
            }
            $t->update(['total_berat' => $b, 'total_nominal' => $n]);
        }
    }
}
