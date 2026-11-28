<?php
# Base URL otomatis (kosong jika pakai php -S, atau /nama-folder jika pakai XAMPP htdocs)
function base_path()
{
    return rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
}

# Membuat URL lengkap, contoh: url('admin/category')
function url($path = '')
{
    return base_path() . '/' . ltrim($path, '/');
}

# Simpan pesan flash (tampil sekali)
function set_flash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

# Ambil lalu hapus pesan flash
function get_flash()
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Fungsi ini untuk menampilkan waktu lalu.
 * Misal: 1 bulan yang lalu, 6 hari yang lalu
 */
function waktu_lalu($date)
{
    if (empty($date)) {
        return '-';
    }

    # Pakai Carbon (dari Composer) jika sudah terinstal
    if (class_exists('\Carbon\Carbon')) {
        return \Carbon\Carbon::parse($date, 'Asia/Jakarta')->diffForHumans();
    }

    # Cadangan jika Composer/Carbon belum diinstal
    $selisih = time() - strtotime($date);
    if ($selisih < 60) {
        return 'beberapa detik yang lalu';
    }
    $satuan = [31536000 => 'tahun', 2592000 => 'bulan', 604800 => 'minggu',
        86400 => 'hari', 3600 => 'jam', 60 => 'menit'];
    foreach ($satuan as $detik => $nama) {
        if ($selisih >= $detik) {
            return floor($selisih / $detik) . ' ' . $nama . ' yang lalu';
        }
    }
}

# Escape output HTML
function e($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}
