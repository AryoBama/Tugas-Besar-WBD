<?php

namespace App\Utils;

class Sanitizer
{

    /**
     * Membersihkan string untuk ditampilkan di HTML (Mencegah XSS).
     * Panggil fungsi ini sebelum pake echo
     * @param string|null $data Data yang akan ditampilkan.
     * @return string Data setelah sanitasi
     */
    public static function escapeOutput(?string $data): string
    {
        if ($data === null) {
            return '';
        }
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Membersihkan string input umum sebelum disimpan ke database.
     * Menghapus spasi berlebih di awal/akhir dan backslashes.
     *
     * @param string|null $data Input dari $_POST atau $_GET.
     * @return string String yang sudah dibersihkan.
     */
    public static function sanitizeString(?string $data): string
    {
        if ($data === null) {
            return '';
        }
        $data = trim($data);
        $data = stripslashes($data);
        return $data;
    }

    /**
     * Membersihkan input dari Rich Text Editor
     * Menghapus tag HTML yang berbahaya saja
     *
     * @param string|null $data HTML mentah
     * @return string HTML yang lebih aman.
     */
    public static function sanitizeRichText(?string $data): string
    {
        if ($data === null) {
            return '';
        }
        
        $data = trim($data);

        // Daftar tag yang diizinkan oleh Quill.js (bisa disesuaikan)
        // Spesifikasi meminta Rich Text Editor, jadi kita tidak bisa strip semua tag.
        $allowed_tags = '<p><strong><em><u><s><ul><ol><li><br><blockquote>';

        return strip_tags($data, $allowed_tags);
    }

    /**
     * Memvalidasi dan membersihkan email.
     *
     * @param string|null $email
     * @return string Email yang bersih atau string kosong jika tidak valid.
     */
    public static function sanitizeEmail(?string $email): string
    {
        if ($email === null) {
            return '';
        }
        $email = self::sanitizeString($email);
        $sanitized_email = filter_var($email, FILTER_SANITIZE_EMAIL);
        
        if (filter_var($sanitized_email, FILTER_VALIDATE_EMAIL)) {
            return $sanitized_email;
        }
        
        return ''; // Kembalikan string kosong jika tidak valid
    }

    /**
     * Membersihkan input agar hanya berisi angka integer.
     *
     * @param mixed $number Input yang diharapkan adalah angka.
     * @return int|null Angka yang bersih atau null jika tidak valid.
     */
    public static function sanitizeInt($number): ?int
    {
        if ($number === null) {
            return null;
        }
        
        // Hapus semua karakter kecuali digit dan tanda plus/minus
        $sanitized_int = filter_var($number, FILTER_SANITIZE_NUMBER_INT);
        
        // Konversi ke integer
        $int_val = (int)$sanitized_int;
        
        // Validasi lagi untuk memastikan itu integer (biar ga error)
        if (filter_var($int_val, FILTER_VALIDATE_INT) !== false) {
            return $int_val;
        }
        
        return null;
    }
}