<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransaksiCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_form_shows_available_layanan_as_select_options(): void
    {
        $user = User::factory()->create();
        $layanan = Layanan::create([
            'nama_layanan' => 'Cuci kiloan',
            'harga_per_kg' => 7000,
            'estimasi' => '2 hari',
        ]);

        $this->actingAs($user)
            ->get(route('transaksi.create'))
            ->assertOk()
            ->assertSee('name="layanan_id"', false)
            ->assertSee('value="'.$layanan->id.'"', false)
            ->assertSee('Cuci kiloan')
            ->assertSeeInOrder([
                'href="'.route('transaksi.create').'"',
                'Transaksi Laundry',
                'href="'.route('transaksi.index').'"',
                'Rekap Transaksi',
            ], false);
    }

    public function test_create_form_explains_when_no_layanan_is_available(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)
            ->get(route('transaksi.create'))
            ->assertOk()
            ->assertSee('Belum ada layanan yang tersedia.')
            ->assertSee(route('layanan.create'));
    }
}
