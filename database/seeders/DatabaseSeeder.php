<?php

namespace Database\Seeders;

use App\Models\Outlet;
use App\Models\Member;
use App\Models\User;
use App\Models\Paket;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create outlets
        $outlet1 = Outlet::create([
            'nama' => 'Outlet Pusat',
            'alamat' => 'Jl. Merdeka No. 1, Jakarta',
            'tlp' => '021-12345678',
        ]);

        $outlet2 = Outlet::create([
            'nama' => 'Outlet Cabang',
            'alamat' => 'Jl. Sudirman No. 2, Jakarta',
            'tlp' => '021-87654321',
        ]);

        // Create users
        User::create([
            'nama' => 'Admin Utama',
            'username' => 'admin',
            'password' => Hash::make('admin'),
            'id_outlet' => $outlet1->id,
            'role' => 'admin',
        ]);

        User::create([
            'nama' => 'Kasir Merah',
            'username' => 'kasir',
            'password' => Hash::make('kasir'),
            'id_outlet' => $outlet1->id,
            'role' => 'kasir',
        ]);

        User::create([
            'nama' => 'Owner Laundry',
            'username' => 'owner',
            'password' => Hash::make('owner'),
            'id_outlet' => $outlet1->id,
            'role' => 'owner',
        ]);

        User::create([
            'nama' => 'Kasir Putih',
            'username' => 'kasir2',
            'password' => Hash::make('kasir2'),
            'id_outlet' => $outlet2->id,
            'role' => 'kasir',
        ]);

        // Create members
        $members = [
            Member::create(['nama' => 'Budi Santoso', 'alamat' => 'Jl. Gatot Subroto No. 10', 'jenis_kelamin' => 'L', 'tlp' => '08123456789']),
            Member::create(['nama' => 'Siti Nurhaliza', 'alamat' => 'Jl. Ahmad Yani No. 5', 'jenis_kelamin' => 'P', 'tlp' => '08234567890']),
            Member::create(['nama' => 'Ahmad Hidayat', 'alamat' => 'Jl. Diponegoro No. 15', 'jenis_kelamin' => 'L', 'tlp' => '08345678901']),
            Member::create(['nama' => 'Nur Insani', 'alamat' => 'Jl. Imam Bonjol No. 20', 'jenis_kelamin' => 'P', 'tlp' => '08456789012']),
            Member::create(['nama' => 'Reza Pahlawan', 'alamat' => 'Jl. Sisingamangaraja No. 8', 'jenis_kelamin' => 'L', 'tlp' => '08567890123']),
        ];

        // Create pakets
        $pakets = [
            ['id_outlet' => $outlet1->id, 'jenis' => 'kiloan', 'nama_paket' => 'Cuci Kiloan Reguler', 'harga' => 5000],
            ['id_outlet' => $outlet1->id, 'jenis' => 'kiloan', 'nama_paket' => 'Cuci Kiloan Express', 'harga' => 7000],
            ['id_outlet' => $outlet1->id, 'jenis' => 'selimut', 'nama_paket' => 'Cuci Selimut', 'harga' => 25000],
            ['id_outlet' => $outlet1->id, 'jenis' => 'bed_cover', 'nama_paket' => 'Cuci Bed Cover', 'harga' => 30000],
            ['id_outlet' => $outlet1->id, 'jenis' => 'kaos', 'nama_paket' => 'Cuci Kaos', 'harga' => 3000],
            ['id_outlet' => $outlet1->id, 'jenis' => 'tain', 'nama_paket' => 'Cuci Pakaian In', 'harga' => 4000],
            ['id_outlet' => $outlet2->id, 'jenis' => 'kiloan', 'nama_paket' => 'Cuci Kiloan Reguler', 'harga' => 5000],
            ['id_outlet' => $outlet2->id, 'jenis' => 'selimut', 'nama_paket' => 'Cuci Selimut', 'harga' => 25000],
        ];

        foreach ($pakets as $paket) {
            Paket::create($paket);
        }

        // Create sample transactions
        $transaksi = Transaksi::create([
            'id_outlet' => $outlet1->id,
            'kode_invoice' => 'INV-20260101000001',
            'id_member' => $members[0]->id,
            'tgl' => now(),
            'batas_waktu' => now()->addDays(2),
            'biaya_tambahan' => 10000,
            'diskon' => 5,
            'pajak' => 5000,
            'status' => 'siap_ambil',
            'dibayar' => 'yes',
            'tgl_bayar' => now(),
            'id_user' => User::where('role', 'kasir')->first()->id,
        ]);

        DetailTransaksi::create([
            'id_transaksi' => $transaksi->id,
            'id_paket' => Paket::where('id_outlet', $outlet1->id)->first()->id,
            'qty' => 5,
            'keterangan' => 'Kiloan biasa',
        ]);

        $transaksi2 = Transaksi::create([
            'id_outlet' => $outlet1->id,
            'kode_invoice' => 'INV-20260102000002',
            'id_member' => $members[1]->id,
            'tgl' => now(),
            'batas_waktu' => now()->addDays(3),
            'biaya_tambahan' => 0,
            'diskon' => 0,
            'pajak' => 0,
            'status' => 'sedang_diproses',
            'dibayar' => 'no',
            'id_user' => User::where('role', 'kasir')->first()->id,
        ]);

        DetailTransaksi::create([
            'id_transaksi' => $transaksi2->id,
            'id_paket' => Paket::where('jenis', 'selimut')->first()->id,
            'qty' => 1,
            'keterangan' => 'Selimut tebal',
        ]);
    }
}
