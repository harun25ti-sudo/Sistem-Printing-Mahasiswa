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

    public function test_non_admin_complaint_thread_reply_and_admin_broadcast(): void
    {
        Storage::fake('public');

        $buyer = User::create([
            'name' => 'Pembeli Test',
            'email' => 'buyer@example.test',
            'password' => bcrypt('password'),
            'role' => 'pelanggan',
            'status' => 'approved',
        ]);

        $admin1 = User::create([
            'name' => 'Admin Satu',
            'email' => 'admin1@example.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $admin2 = User::create([
            'name' => 'Admin Dua',
            'email' => 'admin2@example.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        // Non-admin tidak boleh buat chat baru langsung (harus lewat komplain)
        $this->actingAs($buyer)->post('/lembar/messages', [
            'type' => 'chat',
            'subject' => 'Chat langsung',
            'body' => 'Halo',
        ])->assertStatus(403);

        // Non-admin kirim komplain ke Admin
        $this->actingAs($buyer)->post('/lembar/messages', [
            'type' => 'complaint',
            'subject' => 'Hasil cetak terpotong',
            'body' => 'Mohon dicek ulang halaman 3.',
            'attachment' => UploadedFile::fake()->create('bukti.pdf', 500, 'application/pdf'),
            'redirect_to' => 'complaints',
        ])->assertRedirect('/lembar/complaints');

        $thread = Message::whereNull('parent_id')->first();
        $this->assertNotNull($thread);

        // Admin membalas thread komplain
        $this->actingAs($admin1)->post('/lembar/messages', [
            'parent_id' => $thread->id,
            'body' => 'Kami sudah koordinasi dengan mitra.',
        ])->assertRedirect("/lembar/messages/{$thread->id}");

        // Pembeli bisa melihat dan membalas di thread tersebut
        $this->actingAs($buyer)->get("/lembar/messages/{$thread->id}")
            ->assertStatus(200)
            ->assertSee('Kami sudah koordinasi dengan mitra.');

        // Admin kirim Pusat Bantuan ke semua akun
        $this->actingAs($admin1)->post('/lembar/messages', [
            'recipient_id' => 'all',
            'type' => 'system',
            'subject' => 'Maintenance Sistem',
            'body' => 'Sistem akan maintenance malam ini.',
        ])->assertRedirect();

        $this->actingAs($buyer)->get('/lembar/messages')->assertSee('Maintenance Sistem');
        $this->actingAs($admin2)->get('/lembar/messages')->assertSee('Maintenance Sistem');
    }
}
