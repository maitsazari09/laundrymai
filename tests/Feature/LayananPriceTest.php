<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayananPriceTest extends TestCase
{
    use RefreshDatabase;

    public function test_layanan_price_with_thousands_separator_is_saved_as_a_number(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('layanan.store'), [
                'nama_layanan' => 'Cuci kiloan',
                'harga_per_kg' => '12.000',
                'estimasi' => '2 hari',
            ])
            ->assertRedirect(route('layanan.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('layanans', [
            'nama_layanan' => 'Cuci kiloan',
            'harga_per_kg' => 12000,
        ]);

        $this->assertEquals(12000, Layanan::firstOrFail()->harga_per_kg);
    }

    public function test_edit_layanan_form_formats_the_existing_price_with_thousands_separator(): void
    {
        $user = User::factory()->create();
        $layanan = Layanan::create([
            'nama_layanan' => 'Cuci kiloan',
            'harga_per_kg' => 12000,
            'estimasi' => '2 hari',
        ]);

        $this->actingAs($user)
            ->get(route('layanan.edit', $layanan))
            ->assertOk()
            ->assertSee('value="12.000"', false);
    }
}
