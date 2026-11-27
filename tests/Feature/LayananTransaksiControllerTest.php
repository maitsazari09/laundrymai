<?php

namespace Tests\Feature;

use App\Http\Controllers\LayananController;
use App\Http\Controllers\TransaksiController;
use Tests\TestCase;

class LayananTransaksiControllerTest extends TestCase
{
    public function test_layanan_routes_match_resource_controller_actions(): void
    {
        $routes = app('router')->getRoutes();

        $this->assertSame(LayananController::class.'@index', $routes->getByName('layanan.index')->getActionName());
        $this->assertSame(LayananController::class.'@create', $routes->getByName('layanan.create')->getActionName());
        $this->assertSame(LayananController::class.'@store', $routes->getByName('layanan.store')->getActionName());
        $this->assertSame(LayananController::class.'@edit', $routes->getByName('layanan.edit')->getActionName());
        $this->assertSame(LayananController::class.'@update', $routes->getByName('layanan.update')->getActionName());
        $this->assertSame(LayananController::class.'@destroy', $routes->getByName('layanan.destroy')->getActionName());
    }

    public function test_transaksi_routes_only_register_supported_actions(): void
    {
        $routes = app('router')->getRoutes();

        $this->assertSame(TransaksiController::class.'@index', $routes->getByName('transaksi.index')->getActionName());
        $this->assertSame(TransaksiController::class.'@create', $routes->getByName('transaksi.create')->getActionName());
        $this->assertSame(TransaksiController::class.'@store', $routes->getByName('transaksi.store')->getActionName());
        $this->assertSame(TransaksiController::class.'@selesai', $routes->getByName('transaksi.selesai')->getActionName());
        $this->assertNull($routes->getByName('transaksi.show'));
        $this->assertNull($routes->getByName('transaksi.edit'));
        $this->assertNull($routes->getByName('transaksi.update'));
        $this->assertNull($routes->getByName('transaksi.destroy'));
    }

    public function test_layanan_and_transaksi_routes_require_authentication(): void
    {
        $this->getJson('/layanan')->assertUnauthorized();
        $this->getJson('/transaksi')->assertUnauthorized();
    }
}
