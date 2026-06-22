<?php

namespace App\Utils;

use DateTime;
use DateTimeZone;
use Exception;

class Helpers{

    public static function formatDate(?string $timestampString): string
    {
        if (empty($timestampString)) {
            return '';
        }

        try {
            $date = new DateTime($timestampString);

            $englishFormat = $date->format('d F Y');

            $bulanInggris = [
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ];
            $bulanIndonesia = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];

            return str_replace($bulanInggris, $bulanIndonesia, $englishFormat);

        } catch (\Exception $e) {
            return 'Tanggal tidak valid';
        }
    }

    public static function toIndonesianTime(?string $timestampString): string
    {
        if (empty($timestampString)) {
            return '';
        }

        try {

            $utcZone = new DateTimeZone('UTC');
            $date = new DateTime($timestampString, $utcZone);

            $wibZone = new DateTimeZone('Asia/Jakarta');

            $date->setTimezone($wibZone);


            return $date->format('H:i') . ' WIB';

        } catch (Exception $e) {
            return 'Waktu tidak valid';
        }
    }

    public static function formatRupiah($amount) {
        return 'Rp' . number_format($amount, 0, ',', '.');
    }

    public static function renderStatusBadge($status) {
        $badges = [
            'waiting_approval' => '<span class="badge badge-waiting">Menunggu Konfirmasi</span>',
            'approved' => '<span class="badge badge-approved">Disetujui</span>',
            'on_delivery' => '<span class="badge badge-delivery">Dalam Pengiriman</span>',
            'received' => '<span class="badge badge-received">Selesai</span>',
            'rejected' => '<span class="badge badge-rejected">Ditolak</span>'
        ];
        return $badges[$status] ?? '<span class="badge">'.htmlspecialchars($status).'</span>';
    }

    public static function renderSellerActionButtons($order) {
        $orderId = htmlspecialchars($order['order_id']);
        $html = "<button class=\"btn btn-outline btn-detail\" data-order-id=\"$orderId\">Lihat Detail</button>";

        if ($order['status'] === 'waiting_approval') {
            $html .= "<button class=\"btn btn-primary btn-approve\" data-order-id=\"$orderId\">Approve</button>";
            $html .= "<button class=\"btn btn-danger btn-reject\" data-order-id=\"$orderId\">Reject</button>";
        } elseif ($order['status'] === 'approved') {
            $html .= "<button class=\"btn btn-primary btn-delivery\" data-order-id=\"$orderId\">Kirim Barang</button>";
        }
        return $html;
    }

    public static function showToast() {
        if (isset($_SESSION['flash_message'])) {
            
            $flash = $_SESSION['flash_message']; 
            $type_string = $flash['type'];
            
            $title   = json_encode($flash['title'] ?? 'Notifikasi');
            $message = json_encode($flash['message'] ?? '');
            
            unset($_SESSION['flash_message']);

            echo "
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    if (window.Toast && typeof window.Toast['$type_string'] === 'function') {
                        
                        window.Toast['$type_string']($title, $message);

                    } else {
                        console.warn('Tipe Toast \"$type_string\" tidak ditemukan.');
                    }
                });
            </script>
            ";
        }
    }
}