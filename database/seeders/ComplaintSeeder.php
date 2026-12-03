<?php

namespace Database\Seeders;

use App\Models\Complaint;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    public function run(): void
    {
        $complaints = [
            [
                'ticket_number' => 'TIK-2026-004',
                'title' => 'Hasil cetak tidak sesuai pesanan',
                'order_number' => 'ORD-2026-019',
                'reporter_name' => 'Nadia Putri (Pembeli)',
                'partner_name' => 'Mitra Print Sudut',
                'message' => 'Hasil cetak halaman 12 s/d 18 buram dan terdapat garis tinta hitam melintang pada cover jilid. Mohon dilakukan cetak ulang atau refund.',
                'attachments' => 'bukti_buram_1.jpg, bukti_buram_2.jpg',
                'order_status_note' => 'Dalam Investigasi',
                'resolution_note' => null,
                'status' => 'open',
                'created_at' => now()->subHour(),
            ],
            [
                'ticket_number' => 'TIK-2026-003',
                'title' => 'Keterlambatan pengantaran kurir',
                'order_number' => 'ORD-2026-014',
                'reporter_name' => 'Harun Al Rasyid (Pembeli)',
                'partner_name' => 'KertasKita Printing',
                'message' => 'Pesanan melebihi estimasi waktu pengantaran kampus.',
                'attachments' => null,
                'order_status_note' => 'Selesai',
                'resolution_note' => 'Paket telah diserahterimakan kurir dan pembeli telah konfirmasi.',
                'status' => 'resolved',
                'created_at' => '2026-11-01 13:00:00',
            ],
        ];

        foreach ($complaints as $item) {
            Complaint::updateOrCreate(['ticket_number' => $item['ticket_number']], $item);
        }
    }
}
