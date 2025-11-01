<?php
// app/helpers/DateHelper.php

class DateHelper
{
    /**
     * Format tanggal ke bentuk yang diinginkan
     */
    public static function format($date, $format = 'd-m-Y')
    {
        $dt = new DateTime($date);
        return $dt->format($format);
    }

    /**
     * Hitung umur berdasarkan tanggal lahir
     */
    public static function age($birthdate)
    {
        $birth = new DateTime($birthdate);
        $today = new DateTime();
        return $birth->diff($today)->y;
    }

    /**
     * Hitung selisih waktu (human readable)
     * Contoh: "2 hari yang lalu", "5 jam yang lalu"
     */
    public static function diffHuman($date)
    {
        $time = new DateTime($date);
        $now = new DateTime();
        $diff = $now->getTimestamp() - $time->getTimestamp();

        if ($diff < 60) return "$diff detik yang lalu";
        if ($diff < 3600) return floor($diff / 60) . " menit yang lalu";
        if ($diff < 86400) return floor($diff / 3600) . " jam yang lalu";
        if ($diff < 604800) return floor($diff / 86400) . " hari yang lalu";
        if ($diff < 2592000) return floor($diff / 604800) . " minggu yang lalu";
        if ($diff < 31536000) return floor($diff / 2592000) . " bulan yang lalu";
        return floor($diff / 31536000) . " tahun yang lalu";
    }

    /**
     * Konversi tanggal ke format MySQL (Y-m-d H:i:s)
     */
    public static function toMysql($date)
    {
        $dt = new DateTime($date);
        return $dt->format('Y-m-d H:i:s');
    }

    /**
     * Cek apakah tanggal termasuk hari Sabtu/Minggu
     */
    public static function isWeekend($date)
    {
        $dt = new DateTime($date);
        $day = $dt->format('N'); // 6 = Sabtu, 7 = Minggu
        return ($day >= 6);
    }
}
