<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        // [nama, jabatan, departemen, gaji]
        $karyawan = [
            ['Budi Santoso',     'Kepala SPPG',          'Manajemen',          6500000],
            ['Wawan Kurnia',     'Staf Administrasi',    'Manajemen',          3500000],
            ['Siti Rahmawati',   'Ahli Gizi',            'Gizi',               6000000],
            ['Nurul Aini',       'Ahli Gizi',            'Gizi',               5800000],
            ['Dewi Lestari',     'Akuntan',              'Keuangan',           6000000],
            ['Rina Marlina',     'Staf Administrasi',    'Keuangan',           3500000],
            ['Asep Saepudin',    'Juru Masak',           'Pengolahan Makanan', 3500000],
            ['Euis Komalasari',  'Juru Masak',           'Pengolahan Makanan', 3500000],
            ['Dadang Supriatna', 'Asisten Dapur',        'Pengolahan Makanan', 3000000],
            ['Rudi Hartono',     'Asisten Dapur',        'Pengolahan Makanan', 3000000],
            ['Neneng Hasanah',   'Staf Persiapan Bahan', 'Pengolahan Makanan', 2800000],
            ['Yanti Susilawati', 'Staf Persiapan Bahan', 'Pengolahan Makanan', 2800000],
            ['Ujang Rohman',     'Staf Pemorsian',       'Distribusi',         2800000],
            ['Lilis Suryani',    'Staf Pemorsian',       'Distribusi',         2800000],
            ['Agus Setiawan',    'Kurir Distribusi',     'Distribusi',         3000000],
            ['Cecep Hidayat',    'Kurir Distribusi',     'Distribusi',         3000000],
            ['Hendra Gunawan',   'Sopir',                'Distribusi',         3200000],
            ['Iis Rosita',       'Staf Pencucian',       'Kebersihan',         2700000],
            ['Tini Sumarni',     'Staf Pencucian',       'Kebersihan',         2700000],
            ['Ade Kurniawan',    'Petugas Kebersihan',   'Kebersihan',         2700000],
        ];

        foreach ($karyawan as $i => [$nama, $jabatan, $departemen, $gaji]) {
            Employee::updateOrCreate(
                ['nik' => 'SPPG-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT)],
                [
                    'nama'          => $nama,
                    'jabatan'       => $jabatan,
                    'departemen'    => $departemen,
                    'tanggal_masuk' => now()->subDays(rand(20, 600))->toDateString(),
                    'gaji'          => $gaji,
                ]
            );
        }
    }
}