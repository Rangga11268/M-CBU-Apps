<?php

namespace Database\Seeders;

use App\Models\Counter;
use Illuminate\Database\Seeder;

class CounterSeeder extends Seeder
{
    public function run(): void
    {
        $counters = [
            // PO MGI
            ['brand' => 'MGI', 'name' => 'Pool Pusat Bandung (Panyileukan)', 'city' => 'Bandung', 'address' => 'Jl. Soekarno-Hatta No.768, Cipadung Kidul, Kec. Panyileukan', 'open_hours' => '24 Jam', 'phone' => '(022) 7814665 / 0857-0188-1076'],
            ['brand' => 'MGI', 'name' => 'Pool & Loket Leuwipanjang', 'city' => 'Bandung', 'address' => 'Jl. Soekarno-Hatta No.299, Situsaeur (area Terminal Leuwipanjang)', 'open_hours' => '04:00 – 22:00 WIB', 'phone' => '0895-1560-9884'],
            ['brand' => 'MGI', 'name' => 'Agen MGI Cileunyi', 'city' => 'Kab. Bandung', 'address' => 'Jl. Nanggeleng – Cirahayu, Cileunyi Wetan (area GT Cileunyi)', 'open_hours' => '04:30 – 21:00 WIB', 'phone' => '0812-2045-1205'],
            ['brand' => 'MGI', 'name' => 'Pool MGI Cijantung (Pasar Rebo)', 'city' => 'Jakarta Timur', 'address' => 'Kawasan Susukan, Kec. Ciracas, Jakarta Timur', 'open_hours' => '05:00 – 21:00 WIB', 'phone' => '(021) 8400923'],
            ['brand' => 'MGI', 'name' => 'Agen MGI Burangkeng (Setu)', 'city' => 'Kab. Bekasi', 'address' => 'Jl. Raya Setu No.42 (samping Gerbang Tol Burangkeng)', 'open_hours' => '06:00 – 21:45 WIB', 'phone' => '+62 857-7800-5065'],
            ['brand' => 'MGI', 'name' => 'Loket Terminal Baranangsiang', 'city' => 'Bogor', 'address' => 'Terminal Baranangsiang, Jl. Pajajaran, Bogor Timur', 'open_hours' => '04:15 – 19:25 WIB', 'phone' => '0878-7028-8865'],
            ['brand' => 'MGI', 'name' => 'Agen Citeureup & Term. Cibinong', 'city' => 'Kab. Bogor', 'address' => 'Jl. Raya Mayor Oking Citeureup & Terminal Cibinong', 'open_hours' => '05:00 – 20:00 WIB', 'phone' => '0877-4407-9229'],
            ['brand' => 'MGI', 'name' => 'Loket Terminal Cileungsi', 'city' => 'Kab. Bogor', 'address' => 'Terminal Cileungsi, Jl. Raya Cileungsi–Jonggol', 'open_hours' => '06:00 – 19:00 WIB', 'phone' => '0812-1894-5507'],
            ['brand' => 'MGI', 'name' => 'Agen Terminal Leuwiliang', 'city' => 'Kab. Bogor', 'address' => 'Terminal Tipe B Leuwiliang, Jl. Raya Leuwiliang No.100', 'open_hours' => '05:00 – 19:00 WIB', 'phone' => '+62 858-1422-2286'],
            ['brand' => 'MGI', 'name' => 'Agen Bus MGI Cibubur', 'city' => 'Depok', 'address' => 'Jl. Alternatif Cibubur (sebelah Sate Maranggi Haji Yetty)', 'open_hours' => '05:00 – 19:00 WIB', 'phone' => '0812-1894-5507'],
            ['brand' => 'MGI', 'name' => 'Agen Terminal Depok & Margonda', 'city' => 'Depok', 'address' => 'Terminal Depok & Koridor Jl. Margonda Raya', 'open_hours' => '05:30 – 19:00 WIB', 'phone' => '0813-8391-5559'],
            ['brand' => 'MGI', 'name' => 'Pool & Agen Sukabumi (Sukaraja)', 'city' => 'Sukabumi', 'address' => 'Jl. Raya Sukaraja, Desa Pasirhalang & Term. KH. Ahmad Sanusi', 'open_hours' => '04:30 – 21:00 WIB', 'phone' => '0838-4058-3270'],
            ['brand' => 'MGI', 'name' => 'Pool Bus MGI Palabuhanratu', 'city' => 'Kab. Sukabumi', 'address' => 'Jl. Pelita – Cipatuguran No.15, Palabuhanratu', 'open_hours' => '24 Jam', 'phone' => '(0266) 431093'],
            ['brand' => 'MGI', 'name' => 'Loket Terminal Guntur Melati', 'city' => 'Garut', 'address' => 'Terminal Guntur Melati, Haurpanggung, Tarogong Kidul', 'open_hours' => '04:30 – 20:00 WIB', 'phone' => '+62 821-2944-4456'],

            // PO CBU
            ['brand' => 'CBU', 'name' => 'Pool & Agen CBU Cikarang / Cibitung', 'city' => 'Kab. Bekasi', 'address' => 'Jl. Raya Teuku Umar Km 44, Telaga Asih, Cikarang Barat', 'open_hours' => '08:00 – 21:00 WIB', 'phone' => '0813-3463-5552'],
            ['brand' => 'CBU', 'name' => 'Loket CBU Terminal Cikarang', 'city' => 'Kab. Bekasi', 'address' => 'Terminal Cikarang, Jl. Fatahillah, Kalijaya, Cikarang Barat', 'open_hours' => '05:00 – 21:00 WIB', 'phone' => '0813-3463-5552'],
            ['brand' => 'CBU', 'name' => 'Loket CBU Terminal Bekasi', 'city' => 'Bekasi', 'address' => 'Terminal Bekasi, Jl. Ir. H. Juanda, Margahayu, Bekasi Timur', 'open_hours' => '05:00 – 21:00 WIB', 'phone' => '0813-3463-5552'],
            ['brand' => 'CBU', 'name' => 'Pool Ciracas & Term. Kp. Rambutan', 'city' => 'Jakarta Timur', 'address' => 'Jl. Suci No.20 Ciracas & Terminal Kampung Rambutan', 'open_hours' => '05:00 – 21:00 WIB', 'phone' => '0821-2493-2003'],
            ['brand' => 'CBU', 'name' => 'Loket CBU Terminal Ciakar', 'city' => 'Sumedang', 'address' => 'Jl. Prabu Gajah Agung No.10, Sumedang Utara (area Term. Ciakar)', 'open_hours' => '04:00 – 21:00 WIB', 'phone' => '0812-2451-326'],
            ['brand' => 'CBU', 'name' => 'Loket CBU Terminal Sumber', 'city' => 'Cirebon', 'address' => 'Terminal Sumber, Jl. Sultan Agung No.12, Sumber, Kab. Cirebon', 'open_hours' => '05:00 – 20:00 WIB', 'phone' => '0813-3463-5552'],
        ];

        foreach ($counters as $item) {
            Counter::updateOrCreate(
                ['brand' => $item['brand'], 'name' => $item['name']],
                $item + ['is_active' => true]
            );
        }
    }
}
