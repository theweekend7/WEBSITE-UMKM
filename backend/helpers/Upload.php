<?php
require_once __DIR__ . '/../config/env.php';

class Upload {
    /**
     * Upload file gambar
     * @param array  $file      - $_FILES['nama_field']
     * @param string $folder    - 'images' atau 'bukti-transfer'
     * @return string|false     - nama file yang tersimpan, atau false jika gagal
     */
    public static function image($file, $folder = 'images') {
        if ($file['error'] !== UPLOAD_ERR_OK) return false;
        if ($file['size']  > MAX_FILE_SIZE)   return false;

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ALLOWED_EXT))     return false;

        $uploadDir = $folder === 'bukti-transfer' ? UPLOAD_PATH_BUKTI : UPLOAD_PATH_PRODUK;
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $namaFile = uniqid('img_', true) . '.' . $ext;
        $tujuan   = $uploadDir . $namaFile;

        if (move_uploaded_file($file['tmp_name'], $tujuan)) return $namaFile;
        return false;
    }
}
?>
