<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Mitra;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BuyerFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_buyer_routes_and_dashboard_redirects_pelanggan(): void
    {
        $this->get('/lembar/buyer/home')->assertRedirect('/login');

        $buyer = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'password' => bcrypt('password'),
            'role' => 'pelanggan',
            'status' => 'approved',
        ]);

        $this->actingAs($buyer)->get('/dashboard')->assertRedirect('/lembar/buyer/home');
        $this->actingAs($buyer)->get('/lembar/buyer/home')->assertStatus(200);
        $this->actingAs($buyer)->get('/lembar/buyer/marketplace')->assertStatus(200);
        $this->actingAs($buyer)->get('/lembar/buyer/orders')->assertStatus(200);
        $this->actingAs($buyer)->get('/lembar/buyer/addresses')->assertStatus(200);
        $this->actingAs($buyer)->get('/lembar/buyer/profile')->assertStatus(200);
    }

    public function test_buyer_can_create_order_upload_payment_and_manage_address(): void
    {
        Storage::fake('public');

        $buyer = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'password' => bcrypt('password'),
            'role' => 'pelanggan',
            'status' => 'approved',
        ]);

        $mitra = Mitra::create([
            'nama_toko' => 'Print Kampus',
            'nama_pemilik' => 'Andi',
            'email' => 'mitra@example.test',
            'phone' => '08123456789',
            'alamat' => 'Jl. Kampus No. 1',
            'harga_bw' => 300,
            'harga_warna' => 1000,
        ]);

        $this->actingAs($buyer)->post('/lembar/buyer/orders', [
            'mitra_id' => $mitra->mitra_id,
            'document' => UploadedFile::fake()->create('tugas.pdf', 100, 'application/pdf'),
            'paper_size' => 'A4',
            'color_mode' => 'bw',
            'pages' => 10,
            'copies' => 2,
        ])->assertRedirect('/lembar/buyer/orders');

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals(6000, $order->total_amount);

        $this->actingAs($buyer)->post("/lembar/buyer/orders/{$order->id}/payment", [
            'payment_method' => 'QRIS',
            'sender_account' => 'Budi',
            'payment_proof' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect('/lembar/buyer/orders');

        $this->assertNotNull($order->fresh()->payment_proof);

        $this->actingAs($buyer)->post('/lembar/buyer/addresses', [
            'label' => 'Kos',
            'recipient_name' => 'Budi Santoso',
            'phone' => '08123456789',
            'address_line' => 'Jl. Umban Sari No. 10',
        ])->assertRedirect('/lembar/buyer/addresses');

        $this->assertDatabaseHas('addresses', [
            'user_id' => $buyer->id,
            'label' => 'Kos',
            'is_primary' => true,
        ]);
    }
}
