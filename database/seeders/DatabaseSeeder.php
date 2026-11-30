<?php

namespace Database\Seeders;

use App\Models\Alat;
use App\Models\KategoriAlat;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $petugas = User::query()->updateOrCreate(
                ['email' => 'admin@lab.ac.id'],
                [
                    'name' => 'Petugas Laboratorium',
                    'password' => 'password123',
                ]
            );

            $kategoriData = [
                [
                    'nama_kategori' => 'Elektronik & Mikrokontroler',
                    'deskripsi' => 'Perangkat mikrokontroler, papan pengembangan, sensor, dan modul elektronika.',
                ],
                [
                    'nama_kategori' => 'Jaringan Komputer',
                    'deskripsi' => 'Perangkat router, switch, access point, dan alat pengujian jaringan.',
                ],
                [
                    'nama_kategori' => 'Alat Ukur',
                    'deskripsi' => 'Instrumen pengukuran tegangan, arus, frekuensi, dan sinyal elektronik.',
                ],
                [
                    'nama_kategori' => 'Perkakas Lab',
                    'deskripsi' => 'Peralatan perakitan, penyolderan, dan perkakas bantu praktikum.',
                ],
            ];

            $kategoris = [];
            foreach ($kategoriData as $item) {
                $kategoris[$item['nama_kategori']] = KategoriAlat::query()->updateOrCreate(
                    ['nama_kategori' => $item['nama_kategori']],
                    ['deskripsi' => $item['deskripsi']]
                );
            }

            $alatData = [
                ['LAB-001', 'Arduino Uno R3', 'Elektronik & Mikrokontroler', 15, 'Baik'],
                ['LAB-002', 'ESP32 DevKit V1', 'Elektronik & Mikrokontroler', 12, 'Baik'],
                ['LAB-003', 'Raspberry Pi 4 Model B', 'Elektronik & Mikrokontroler', 6, 'Baik'],
                ['LAB-004', 'MikroTik RouterBoard hEX', 'Jaringan Komputer', 8, 'Baik'],
                ['LAB-005', 'Switch Cisco Catalyst 2960', 'Jaringan Komputer', 4, 'Baik'],
                ['LAB-006', 'LAN Cable Tester Digital', 'Jaringan Komputer', 10, 'Rusak Ringan'],
                ['LAB-007', 'Multimeter Digital Fluke 117', 'Alat Ukur', 10, 'Baik'],
                ['LAB-008', 'Osiloskop Digital Rigol DS1054Z', 'Alat Ukur', 5, 'Baik'],
                ['LAB-009', 'Solder Station Hakko FX-888D', 'Perkakas Lab', 8, 'Baik'],
                ['LAB-010', 'Tang Crimping RJ45 Pro', 'Perkakas Lab', 12, 'Baik'],
            ];

            $alats = [];
            foreach ($alatData as [$kode, $nama, $kategoriNama, $stokTotal, $kondisi]) {
                $alats[$kode] = Alat::query()->firstOrCreate(
                    ['kode_alat' => $kode],
                    [
                        'kategori_id' => $kategoris[$kategoriNama]->id,
                        'nama_alat' => $nama,
                        'stok_total' => $stokTotal,
                        'stok_tersedia' => $stokTotal,
                        'kondisi' => $kondisi,
                    ]
                );
            }

            // Hanya buat data peminjaman contoh jika tabel peminjamans masih kosong
            if (Peminjaman::query()->count() === 0) {
                $pinjam1 = Peminjaman::query()->create([
                    'alat_id' => $alats['LAB-001']->id,
                    'user_id' => $petugas->id,
                    'nama_peminjam' => 'Budi Santoso',
                    'nim_peminjam' => '2204010012',
                    'jumlah_pinjam' => 3,
                    'tgl_pinjam' => now()->subDays(2)->toDateString(),
                    'tgl_kembali' => null,
                    'status' => 'Dipinjam',
                ]);
                $alats['LAB-001']->decrement('stok_tersedia', $pinjam1->jumlah_pinjam);

                $pinjam2 = Peminjaman::query()->create([
                    'alat_id' => $alats['LAB-007']->id,
                    'user_id' => $petugas->id,
                    'nama_peminjam' => 'Siti Rahmawati',
                    'nim_peminjam' => '2204010045',
                    'jumlah_pinjam' => 2,
                    'tgl_pinjam' => now()->subDay()->toDateString(),
                    'tgl_kembali' => null,
                    'status' => 'Dipinjam',
                ]);
                $alats['LAB-007']->decrement('stok_tersedia', $pinjam2->jumlah_pinjam);

                Peminjaman::query()->create([
                    'alat_id' => $alats['LAB-004']->id,
                    'user_id' => $petugas->id,
                    'nama_peminjam' => 'Ahmad Fauzi',
                    'nim_peminjam' => '2104010089',
                    'jumlah_pinjam' => 2,
                    'tgl_pinjam' => now()->subDays(7)->toDateString(),
                    'tgl_kembali' => now()->subDays(4)->toDateString(),
                    'status' => 'Dikembalikan',
                ]);
            }
        });
    }
}
