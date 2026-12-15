<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MessageFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_send_complaints_and_messages_with_attachment_and_admin_can_view_all(): void
    {
        Storage::fake('public');

        $buyer = User::create([
            'name' => 'Pembeli Test',
            'email' => 'buyer@example.test',
            'password' => bcrypt('password'),
            'role' => 'pelanggan',
            'status' => 'approved',
        ]);

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@example.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        // Pembeli kirim komplain dengan lampiran
        $this->actingAs($buyer)->post('/lembar/messages', [
            'type' => 'complaint',
            'subject' => 'Hasil cetak terpotong',
            'body' => 'Mohon dicek ulang halaman 3.',
            'attachment' => UploadedFile::fake()->create('bukti.pdf', 500, 'application/pdf'),
            'redirect_to' => 'complaints',
        ])->assertRedirect('/lembar/complaints');

        $this->assertDatabaseHas('messages', [
            'sender_id' => $buyer->id,
            'type' => 'complaint',
            'subject' => 'Hasil cetak terpotong',
        ]);

        // Admin melihat komplain di menu Pesan dan membalas ke pembeli
        $this->actingAs($admin)->get('/lembar/messages')
            ->assertStatus(200)
            ->assertSee('Hasil cetak terpotong');

        $this->actingAs($admin)->post('/lembar/messages', [
            'recipient_id' => $buyer->id,
            'type' => 'chat',
            'subject' => 'Balasan Admin: Hasil cetak terpotong',
            'body' => 'Kami sudah koordinasi dengan mitra untuk cetak ulang.',
        ])->assertRedirect('/lembar/messages');

        $this->actingAs($buyer)->get('/lembar/messages')
            ->assertStatus(200)
            ->assertSee('Balasan Admin: Hasil cetak terpotong');
    }
}
