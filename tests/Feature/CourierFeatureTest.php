<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CourierFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_courier_claims_completes_with_proof_buyer_confirms_and_admin_views_receipt(): void
    {
        $courier = User::create([
            'name' => 'Kurir Kampus',
            'email' => 'kurir@example.test',
            'password' => bcrypt('password'),
            'role' => 'kurir',
            'status' => 'approved',
        ]);

        $buyer = User::create([
            'name' => 'Budi',
            'email' => 'budi@example.test',
            'password' => bcrypt('password'),
            'role' => 'pelanggan',
            'status' => 'approved',
        ]);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $order = Order::create([
            'user_id' => $buyer->id,
            'order_number' => 'ORD-KURIR-001',
            'file_name' => 'makalah.pdf',
            'print_specs' => 'A4 · Hitam putih · 5 hal · 1 salinan',
            'buyer_name' => 'Budi',
            'partner_name' => 'Mitra Print Sudut',
            'total_amount' => 1500,
            'status' => 'siap_diantar',
            'payment_status' => 'verified',
        ]);

        $this->actingAs($courier)->get('/dashboard')->assertRedirect('/lembar/courier/dashboard');
        $this->actingAs($courier)->get('/lembar/courier/dashboard')->assertStatus(200);
        $this->actingAs($courier)->get('/lembar/courier/tasks')->assertStatus(200);
        $this->actingAs($courier)->get('/lembar/courier/history')->assertStatus(200);

        // Kurir ambil pesanan dari dashboard
        $this->actingAs($courier)->post("/lembar/courier/tasks/{$order->id}/claim")
            ->assertRedirect('/lembar/courier/tasks');
        $this->assertEquals($courier->id, $order->fresh()->courier_id);
        $this->assertEquals('Kurir Kampus', $order->fresh()->courier_name);

        // Wajib upload bukti pengiriman
        $this->actingAs($courier)->patch("/lembar/courier/tasks/{$order->id}/complete")
            ->assertSessionHasErrors('delivery_proof');

        Storage::fake('public');
        $this->actingAs($courier)->patch("/lembar/courier/tasks/{$order->id}/complete", [
            'delivery_proof' => UploadedFile::fake()->image('bukti-antar.jpg'),
        ])->assertRedirect('/lembar/courier/tasks');
        $this->assertEquals('selesai', $order->fresh()->status);
        $this->assertNotNull($order->fresh()->delivery_proof);

        // Pelanggan konfirmasi terima pesanan
        $this->actingAs($buyer)->patch("/lembar/buyer/orders/{$order->id}/confirm")
            ->assertRedirect('/lembar/buyer/orders');
        $this->assertNotNull($order->fresh()->buyer_confirmed_at);

        // Admin lihat halaman detail/struk pesanan
        $this->actingAs($admin)->get("/lembar/admin/orders/{$order->id}")
            ->assertStatus(200);
    }
}
