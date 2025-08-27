<?php

use App\Models\Siswa;

function getNamaKelas()
{
    return [
        'Ibnu Khaldun' => 'Ibnu Khaldun',
        'Ibnu Sina' => 'Ibnu Sina',
        'Al-Khawarizmi' => 'Al-Khawarizmi',
    ];
}

function getKelas()
{
    return [
        1 => 1,
        2 => 2,
        3 => 3,
        4 => 4,
        5 => 5,
        6 => 6,
    ];
}

function bulanSPP()
{
    return [7, 8, 9, 10, 11, 12, 1, 2, 3, 4, 5, 6];
}

function ubahNamaBulan($angka)
{
    $namaBulan = [
        '' => '',
        '1' => 'Januari',
        '2' => 'Februari',
        '3' => 'Maret',
        '4' => 'April',
        '5' => 'Mei',
        '6' => 'Juni',
        '7' => 'Juli',
        '8' => 'Agustus',
        '9' => 'September',
        '10' => 'Oktober',
        '11' => 'November',
        '12' => 'Desember',
    ];
    $angka = ltrim($angka, '0');
    return $namaBulan[intval($angka)] ?? 'Bulan tidak ditemukan';
}

function totalSiswa()
{
    return Siswa::count();
}

function formatRupiah($nominal, $prefix = null)
{
    $prefix = $prefix ? $prefix : 'Rp. ';
    return $prefix . number_format($nominal, 0, ',', '.');
}

function terbilang($x)
{
    $angka = ["", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas"];

    if ($x < 12)
        return " " . $angka[$x];
    elseif ($x < 20)
        return terbilang($x - 10) . " belas";
    elseif ($x < 100)
        return terbilang($x / 10) . " puluh" . terbilang($x % 10);
    elseif ($x < 200)
        return "seratus" . terbilang($x - 100);
    elseif ($x < 1000)
        return terbilang($x / 100) . " ratus" . terbilang($x % 100);
    elseif ($x < 2000)
        return "seribu" . terbilang($x - 1000);
    elseif ($x < 1000000)
        return terbilang($x / 1000) . " ribu" . terbilang($x % 1000);
    elseif ($x < 1000000000)
        return terbilang($x / 1000000) . " juta" . terbilang($x % 1000000);
}

function getStatusPembayaranTeks($status)
{
    switch ($status) {
        case 'settlement':
            return 'Sudah Lunas';
        case 'pending':
            return 'Menunggu Pembayaran';
        case 'deny':
            return 'Pembayaran Ditolak';
        case 'expire':
            return 'Pembayaran Kadaluarsa';
        case 'cancel':
            return 'Pembayaran Dibatalkan';
        default:
            return 'Menunggu Pembayaran';
    }
}

function getTahunAjaran()
{
    $bulanAwal = bulanSPP()[0];
    $bulanSekarang = intval(date('m'));
    if ($bulanSekarang >= $bulanAwal) {
        return date('Y');
    }

    return (date('Y') - 1);
}

function getTahunAjaranFull()
{
    return getTahunAjaran() . '/' . (getTahunAjaran() + 1);
}

function getClassName($className)
{
    $class_parts = explode('\\', $className);
    return end($class_parts);
}
