<?php

use Illuminate\Support\Carbon;

function format_angka($angka)
{
    return number_format($angka, 0, ',', '.');
}

function format_rupiah($angka)
{
    return ($angka < 0 ? '-' : '').'Rp '.format_angka(abs($angka));
}

/** Jumlah barang: 2 desimal, tanpa nol di belakang (0,5 / 12). */
function format_jumlah($angka)
{
    return rtrim(rtrim(number_format($angka, 2, ',', '.'), '0'), ',');
}

function tanggal_indonesia($tanggal, $format = 'd M Y')
{
    return $tanggal ? Carbon::parse($tanggal)->translatedFormat($format) : '-';
}
