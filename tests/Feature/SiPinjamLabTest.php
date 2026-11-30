<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\KategoriAlat;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiPinjamLabTest extends TestCase
{
    use RefreshDatabase;

    private User $petugas;

    protected function setUp(): void
    {
        parent::setUp();

        $this->petugas = User::factory()->create([
            'name' => 'Petugas Lab',
            'email' => 'admin@lab.ac.id',
            'password' => 'password123',
        ]);
    }

    public function test_halaman_operasional_wajib_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/kategori')->assertRedirect('/login');
        $this->get('/alat')->assertRedirect('/login');
        $this->get('/peminjaman')->assertRedirect('/login');
    }

    public function test_petugas_dapat_login_dan_logout(): void
    {
        $this->post('/login', [
            'email' => 'admin@lab.ac.id',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => 'admin@lab.ac.id',
            'password' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($this->petugas);

        $this->get('/dashboard')->assertOk()->assertSee('Petugas Lab');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_crud_kategori_dan_proteksi_hapus_kategori_terpakai(): void
    {
        $this->actingAs($this->petugas);

        $this->post('/kategori', [
            'nama_kategori' => 'Alat Ukur',
            'deskripsi' => 'Instrumen pengukuran',
        ])->assertRedirect('/kategori');

        $kategori = KategoriAlat::query()->where('nama_kategori', 'Alat Ukur')->firstOrFail();

        $this->put("/kategori/{$kategori->id}", [
            'nama_kategori' => 'Alat Ukur Presisi',
            'deskripsi' => 'Diperbarui',
        ])->assertRedirect('/kategori');

        $this->assertDatabaseHas('kategori_alats', [
            'id' => $kategori->id,
            'nama_kategori' => 'Alat Ukur Presisi',
        ]);

        Alat::query()->create([
            'kategori_id' => $kategori->id,
            'kode_alat' => 'LAB-099',
            'nama_alat' => 'Multimeter',
            'stok_total' => 5,
            'stok_tersedia' => 5,
            'kondisi' => 'Baik',
        ]);

        $this->delete("/kategori/{$kategori->id}")
            ->assertRedirect('/kategori')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('kategori_alats', ['id' => $kategori->id]);
    }

    public function test_manajemen_alat_stok_otomatis_dan_validasi_stok_sedang_dipinjam(): void
    {
        $this->actingAs($this->petugas);

        $kategori = KategoriAlat::query()->create([
            'nama_kategori' => 'Elektronik',
            'deskripsi' => 'Mikrokontroler',
        ]);

        $this->post('/alat', [
            'kategori_id' => $kategori->id,
            'kode_alat' => 'LAB-001',
            'nama_alat' => 'Arduino Uno',
            'stok_total' => 10,
            'kondisi' => 'Baik',
        ])->assertRedirect('/alat');

        $alat = Alat::query()->where('kode_alat', 'LAB-001')->firstOrFail();
        $this->assertSame(10, $alat->stok_tersedia);

        // Catat peminjaman 4 unit sehingga sedang dipinjam = 4, stok tersedia = 6
        $this->post('/peminjaman', [
            'alat_id' => $alat->id,
            'nama_peminjam' => 'Budi Santoso',
            'nim_peminjam' => '2204010012',
            'jumlah_pinjam' => 4,
            'tgl_pinjam' => now()->toDateString(),
        ])->assertRedirect('/peminjaman');

        // Edit stok_total < 4 harus gagal validasi
        $this->put("/alat/{$alat->id}", [
            'kategori_id' => $kategori->id,
            'kode_alat' => 'LAB-001',
            'nama_alat' => 'Arduino Uno',
            'stok_total' => 3,
            'kondisi' => 'Baik',
        ])->assertSessionHasErrors('stok_total');

        // Edit stok_total = 12 harus membuat stok_tersedia = 12 - 4 = 8
        $this->put("/alat/{$alat->id}", [
            'kategori_id' => $kategori->id,
            'kode_alat' => 'LAB-001',
            'nama_alat' => 'Arduino Uno R3',
            'stok_total' => 12,
            'kondisi' => 'Baik',
        ])->assertRedirect('/alat');

        $alat->refresh();
        $this->assertSame(12, $alat->stok_total);
        $this->assertSame(8, $alat->stok_tersedia);

        // Alat dengan riwayat peminjaman tidak boleh dihapus
        $this->delete("/alat/{$alat->id}")
            ->assertRedirect('/alat')
            ->assertSessionHas('error');
    }

    public function test_peminjaman_filter_dropdown_validasi_stok_dan_pengembalian(): void
    {
        $this->actingAs($this->petugas);

        $kategori = KategoriAlat::query()->create([
            'nama_kategori' => 'Jaringan',
        ]);

        $alatBaik = Alat::query()->create([
            'kategori_id' => $kategori->id,
            'kode_alat' => 'LAB-010',
            'nama_alat' => 'Router MikroTik',
            'stok_total' => 5,
            'stok_tersedia' => 5,
            'kondisi' => 'Baik',
        ]);

        $alatRusak = Alat::query()->create([
            'kategori_id' => $kategori->id,
            'kode_alat' => 'LAB-011',
            'nama_alat' => 'Cable Tester Rusak',
            'stok_total' => 3,
            'stok_tersedia' => 3,
            'kondisi' => 'Rusak Ringan',
        ]);

        $alatKosong = Alat::query()->create([
            'kategori_id' => $kategori->id,
            'kode_alat' => 'LAB-012',
            'nama_alat' => 'Switch Habis',
            'stok_total' => 2,
            'stok_tersedia' => 0,
            'kondisi' => 'Baik',
        ]);

        $this->get('/peminjaman/create')
            ->assertOk()
            ->assertSee('Router MikroTik')
            ->assertDontSee('Cable Tester Rusak')
            ->assertDontSee('Switch Habis');

        // Tolak peminjaman alat Rusak Ringan
        $this->post('/peminjaman', [
            'alat_id' => $alatRusak->id,
            'nama_peminjam' => 'Siti',
            'nim_peminjam' => '2204010002',
            'jumlah_pinjam' => 1,
            'tgl_pinjam' => now()->toDateString(),
        ])->assertSessionHasErrors('alat_id');

        // Tolak jumlah melebihi stok tersedia
        $this->post('/peminjaman', [
            'alat_id' => $alatBaik->id,
            'nama_peminjam' => 'Siti',
            'nim_peminjam' => '2204010002',
            'jumlah_pinjam' => 6,
            'tgl_pinjam' => now()->toDateString(),
        ])->assertSessionHasErrors('jumlah_pinjam');

        // Peminjaman valid mengurangi stok_tersedia
        $this->post('/peminjaman', [
            'alat_id' => $alatBaik->id,
            'nama_peminjam' => 'Siti Rahmawati',
            'nim_peminjam' => '2204010002',
            'jumlah_pinjam' => 2,
            'tgl_pinjam' => now()->toDateString(),
        ])->assertRedirect('/peminjaman');

        $alatBaik->refresh();
        $this->assertSame(3, $alatBaik->stok_tersedia);

        $peminjaman = Peminjaman::query()->firstOrFail();
        $this->assertSame('Dipinjam', $peminjaman->status);
        $this->assertSame($this->petugas->id, $peminjaman->user_id);

        // Pengembalian alat memulihkan stok_tersedia dan mengisi tgl_kembali
        $this->put("/peminjaman/{$peminjaman->id}/kembalikan")
            ->assertRedirect('/peminjaman')
            ->assertSessionHas('success');

        $peminjaman->refresh();
        $alatBaik->refresh();

        $this->assertSame('Dikembalikan', $peminjaman->status);
        $this->assertSame(now()->toDateString(), $peminjaman->tgl_kembali->toDateString());
        $this->assertSame(5, $alatBaik->stok_tersedia);

        // Pengembalian ulang ditolak agar stok tidak bertambah dua kali
        $this->put("/peminjaman/{$peminjaman->id}/kembalikan")
            ->assertRedirect('/peminjaman')
            ->assertSessionHas('error');

        $alatBaik->refresh();
        $this->assertSame(5, $alatBaik->stok_tersedia);
    }
}
