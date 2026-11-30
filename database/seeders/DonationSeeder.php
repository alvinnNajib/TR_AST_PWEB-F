<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DonationSeeder extends Seeder
{
    
    //  Mengisi data awal (dummy) transaksi donasi ke tabel donations.
     
    public function run(): void
    {
        DB::table('donations')->insert([
            [
                'donor_name' => 'Budi Santoso',
                'amount'     => 250000,
                'tujuan'     => 'Bantuan Bencana Alam',
                'message'    => 'Semoga lekas pulih dan bermanfaat bagi saudara kita.',
                'bukti'      => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'donor_name' => 'Siti Aminah',
                'amount'     => 500000,
                'tujuan'     => 'Pendidikan Anak Yatim',
                'message'    => 'Titip rezeki untuk adik-adik yang membutuhkan.',
                'bukti'      => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'donor_name' => 'Hamba Allah',
                'amount'     => 100000,
                'tujuan'     => 'Kesehatan & Medis',
                'message'    => null,
                'bukti'      => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}