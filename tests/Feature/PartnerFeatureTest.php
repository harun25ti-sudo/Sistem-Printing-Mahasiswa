<?php

namespace Tests\Feature;

use App\Models\Mitra;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartnerFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_partner_can_view_all_pages_and_manage_orders_services_and_schedule(): void
    {
        $partnerUser = User::create([
            'name' => 'Mitra Print',
            'email' => 'mitra@example.test',
            'password' => bcrypt('password'),
            'role' => 'mitra',
            'status' => 'approved',
        ]);

        $mitra = Mitra::create([
            'nama_toko' => 'Mitra Print Sudut',
            'nama_pemilik' => 'Mitra Print',
            'email' => 'mitra@example.test',
            'phone' => '08123456789',
            'alamat' => 'Jl. Kampus No. 2',
            'harga_bw' => 300,
            'harga_warna' => 1000,
        ]);

        $order = Order::create([
            'order_number' => 'ORD-TEST-001',
            'file_name' => 'skripsi.pdf',
            'print_specs' => 'A4 · Hitam putih · 10 hal · 1 salinan',
            'buyer_name' => 'Budi',
            'partner_name' => 'Mitra Print Sudut',
            'total_amount' => 3000,
            'status' => 'menunggu_mitra',
            'payment_status' => 'verified',
        ]);

        $this->actingAs($partnerUser)->get('/dashboard')->assertRedirect('/lembar/partner/dashboard');
        $this->actingAs($partnerUser)->get('/lembar/partner/dashboard')->assertStatus(200);
        $this->actingAs($partnerUser)->get('/lembar/partner/incoming')->assertStatus(200);
        $this->actingAs($partnerUser)->get('/lembar/partner/queue')->assertStatus(200);
        $this->actingAs($partnerUser)->get('/lembar/partner/services')->assertStatus(200);
        $this->actingAs($partnerUser)->get('/lembar/partner/schedule')->assertStatus(200);
        $this->actingAs($partnerUser)->get('/lembar/partner/revenue')->assertStatus(200);

        $this->actingAs($partnerUser)->patch("/lembar/partner/incoming/{$order->id}/accept")
            ->assertRedirect('/lembar/partner/incoming');
        $this->assertEquals('sedang_dicetak', $order->fresh()->status);

        $this->actingAs($partnerUser)->patch("/lembar/partner/queue/{$order->id}/ready")
            ->assertRedirect('/lembar/partner/queue');
        $this->assertEquals('siap_diantar', $order->fresh()->status);

        $this->actingAs($partnerUser)->patch('/lembar/partner/services', [
            'nama_toko' => 'Mitra Print Sudut',
            'lokasi' => 'Rumbai',
            'alamat' => 'Jl. Kampus No. 2',
            'harga_bw' => 350,
            'harga_warna' => 1200,
            'cetak_warna' => '1',
        ])->assertRedirect('/lembar/partner/services');
        $this->assertEquals(350, (int) $mitra->fresh()->harga_bw);

        $this->actingAs($partnerUser)->patch('/lembar/partner/schedule', [
            'status' => 'nonaktif',
            'kapasitas_maks' => 10,
        ])->assertRedirect('/lembar/partner/schedule');
        $this->assertEquals('nonaktif', $mitra->fresh()->status);
        $this->assertEquals(10, $mitra->fresh()->kapasitas_maks);
    }
}
