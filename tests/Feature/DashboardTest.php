<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_receives_laundry_summary_data(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        $layanan = Layanan::create([
            'nama_layanan' => 'Cuci kiloan',
            'harga_per_kg' => 7000,
            'estimasi' => '2 hari',
        ]);

        Transaksi::create([
            'nama_pelanggan' => 'Pelanggan Proses',
            'no_hp' => '08123456789',
            'layanan_id' => $layanan->id,
            'berat' => 2,
            'total_harga' => 14000,
            'status' => 'Proses',
            'tanggal_masuk' => now()->toDateString(),
        ]);

        Transaksi::create([
            'nama_pelanggan' => 'Pelanggan Selesai',
            'no_hp' => '08123456789',
            'layanan_id' => $layanan->id,
            'berat' => 3,
            'total_harga' => 21000,
            'status' => 'Selesai',
            'tanggal_masuk' => now()->toDateString(),
        ]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('jumlahLayanan', 1)
            ->assertViewHas('jumlahTransaksi', 2)
            ->assertViewHas('transaksiProses', 1)
            ->assertViewHas('transaksiSelesai', 1)
            ->assertViewHas('totalPendapatan', 35000);
    }
}
