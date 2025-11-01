<?php
// app/helpers/Csrf.php

class Csrf
{
    /**
     * Menghasilkan token CSRF baru dan simpan di session
     */
    public static function generateToken()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $token = bin2hex(random_bytes(32)); // token acak 64 karakter
        $_SESSION['csrf_token'] = $token;
        return $token;
    }

    /**
     * Ambil token yang sudah ada, kalau belum buat baru
     */
    public static function getToken()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Verifikasi token dari request POST
     */
    public static function verifyOrFail($tokenFromForm)
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $valid = isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $tokenFromForm);

        if (!$valid) {
            http_response_code(403);
            die('<h2>403 Forbidden</h2><p>Invalid CSRF token.</p>');
        }

        // Hapus token setelah dipakai agar tidak bisa digunakan ulang
        unset($_SESSION['csrf_token']);
    }
}
