<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    // Departemen (bagian) di SPPG, dipakai untuk dropdown, filter, dan validasi
    public const DEPARTEMEN = [
        'Manajemen',
        'Gizi',
        'Keuangan',
        'Pengolahan Makanan',
        'Distribusi',
        'Kebersihan',
    ];

    // Saran jabatan (pengguna tetap boleh mengetik jabatan lain)
    public const JABATAN = [
        'Kepala SPPG',
        'Ahli Gizi',
        'Akuntan',
        'Staf Administrasi',
        'Juru Masak',
        'Asisten Dapur',
        'Staf Persiapan Bahan',
        'Staf Pemorsian',
        'Kurir Distribusi',
        'Sopir',
        'Staf Pencucian',
        'Petugas Kebersihan',
    ];

    protected $fillable = [
        'nik',
        'nama',
        'jabatan',
        'departemen',
        'tanggal_masuk',
        'gaji',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'gaji'          => 'integer',
    ];

    // Contoh: Rp 3.500.000
    public function getGajiRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->gaji, 0, ',', '.');
    }

    // Contoh: 1 tahun 3 bulan
    public function getMasaKerjaAttribute(): string
    {
        $selisih = $this->tanggal_masuk->diff(now());

        if ($selisih->y === 0 && $selisih->m === 0) {
            return 'Kurang dari 1 bulan';
        }

        $teks = [];
        if ($selisih->y > 0) $teks[] = $selisih->y . ' tahun';
        if ($selisih->m > 0) $teks[] = $selisih->m . ' bulan';

        return implode(' ', $teks);
    }

    // Inisial nama untuk avatar, contoh: "Siti Rahmawati" → "SR"
    public function getInisialAttribute(): string
    {
        $kata = preg_split('/\s+/', trim($this->nama));
        $inisial = mb_substr($kata[0], 0, 1) . (isset($kata[1]) ? mb_substr($kata[1], 0, 1) : '');

        return mb_strtoupper($inisial);
    }

    // Warna badge Bootstrap per departemen
    public function getWarnaDepartemenAttribute(): string
    {
        return match ($this->departemen) {
            'Manajemen'          => 'primary',
            'Gizi'               => 'success',
            'Keuangan'           => 'warning',
            'Pengolahan Makanan' => 'danger',
            'Distribusi'         => 'info',
            default              => 'secondary',
        };
    }
}