<?php

if (!function_exists('tanggal_indo')) {
    function tanggal_indo($datetime)
    {
        if (!$datetime) return '-';

        $hari = [
            'Sun' => 'Minggu', 'Mon' => 'Senin', 'Tue' => 'Selasa',
            'Wed' => 'Rabu', 'Thu' => 'Kamis', 'Fri' => 'Jumat', 'Sat' => 'Sabtu'
        ];

        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        try {
            $utc = new DateTime($datetime, new DateTimeZone('UTC'));
            $utc->setTimezone(new DateTimeZone('Asia/Makassar'));

            $hariIni = $hari[$utc->format('D')] ?? $utc->format('l');
            $tanggal = $utc->format('d');
            $bulanNum = (int) $utc->format('m');
            $tahun = $utc->format('Y');
            $jam = $utc->format('H:i');

            return "$hariIni, $tanggal " . ($bulan[$bulanNum] ?? '') . " $tahun pukul $jam WITA";
        } catch (Exception $e) {
            return $datetime;
        }
    }
}
