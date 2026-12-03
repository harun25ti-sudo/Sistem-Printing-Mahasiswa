<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $orders = [
            [
                'order_number' => 'ORD-2026-018',
                'file_name' => 'Laporan Praktikum Jarkom.pdf',
                'print_specs' => 'A4 · Hitam putih · 2 salinan',
                'buyer_name' => 'Harun Al Rasyid',
                'partner_name' => 'Mitra Print Sudut',
                'total_amount' => 45000,
                'status' => 'sedang_dicetak',
                'payment_method' => 'QRIS ShopeePay',
                'sender_account' => 'Harun Al Rasyid (ShopeePay)',
                'payment_proof' => 'Screenshot_ShopeePay_06112026.png',
                'payment_uploaded_at' => '2026-11-06 14:10:00',
                'payment_status' => 'verified',
                'created_at' => '2026-11-06 14:05:00',
            ],
            [
                'order_number' => 'ORD-2026-019',
                'file_name' => 'Proposal Kegiatan.pdf',
                'print_specs' => 'A4 · Berwarna · 1 salinan',
                'buyer_name' => 'Nadia Putri',
                'partner_name' => 'Mitra Print Sudut',
                'total_amount' => 32000,
                'status' => 'menunggu_bayar',
                'payment_method' => 'QRIS / Transfer Bank Mandiri',
                'sender_account' => 'Nadia Putri (Bank Mandiri)',
                'payment_proof' => 'Screenshot QRIS Mandiri_06112026.png',
                'payment_uploaded_at' => '2026-11-06 15:42:00',
                'payment_status' => 'pending',
                'created_at' => '2026-11-06 15:35:00',
            ],
            [
                'order_number' => 'ORD-2026-020',
                'file_name' => 'Makalah Etika Profesi.pdf',
                'print_specs' => 'A4 · Hitam putih · 1 salinan',
                'buyer_name' => 'Dinda Safitri',
                'partner_name' => 'Mitra Print Sudut',
                'total_amount' => 21000,
                'status' => 'menunggu_mitra',
                'payment_method' => 'Transfer BCA',
                'sender_account' => 'Dinda Safitri (BCA)',
                'payment_proof' => 'Bukti_BCA_06112026.png',
                'payment_uploaded_at' => '2026-11-06 16:00:00',
                'payment_status' => 'verified',
                'created_at' => '2026-11-06 15:55:00',
            ],
            [
                'order_number' => 'ORD-2026-016',
                'file_name' => 'Modul Basis Data.pdf',
                'print_specs' => 'A4 · Hitam putih · 1 salinan',
                'buyer_name' => 'Fajar Ramadhan',
                'partner_name' => 'Mitra Print Sudut',
                'total_amount' => 28000,
                'status' => 'siap_diantar',
                'payment_method' => 'QRIS Dana',
                'sender_account' => 'Fajar Ramadhan (DANA)',
                'payment_proof' => 'Bukti_DANA_05112026.png',
                'payment_uploaded_at' => '2026-11-05 10:15:00',
                'payment_status' => 'verified',
                'created_at' => '2026-11-05 10:00:00',
            ],
            [
                'order_number' => 'ORD-2026-014',
                'file_name' => 'Tugas Pancasila.pdf',
                'print_specs' => 'A4 · Hitam putih · 1 salinan',
                'buyer_name' => 'Harun Al Rasyid',
                'partner_name' => 'KertasKita Printing',
                'total_amount' => 18000,
                'status' => 'selesai',
                'payment_method' => 'QRIS GoPay',
                'sender_account' => 'Harun Al Rasyid (GoPay)',
                'payment_proof' => 'Bukti_GoPay_01112026.png',
                'payment_uploaded_at' => '2026-11-01 09:20:00',
                'payment_status' => 'verified',
                'created_at' => '2026-11-01 09:00:00',
            ],
        ];

        foreach ($orders as $order) {
            Order::updateOrCreate(['order_number' => $order['order_number']], $order);
        }
    }
}
