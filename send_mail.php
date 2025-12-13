<?php
// send_mail.php

// Header agar browser tahu responsenya berupa JSON
header('Content-Type: application/json');

// Pastikan request method-nya POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Ambil & Bersihkan Data dari Input Form
    // htmlspecialchars digunakan untuk mencegah kode jahat (XSS)
    $nama     = htmlspecialchars(strip_tags($_POST['user_name']));
    $whatsapp = htmlspecialchars(strip_tags($_POST['user_wa']));
    $domisili = htmlspecialchars(strip_tags($_POST['user_address']));
    $toko     = htmlspecialchars(strip_tags($_POST['user_shop']));

    // 2. Validasi Sederhana
    if (empty($nama) || empty($whatsapp) || empty($domisili)) {
        echo json_encode(["status" => "error", "message" => "Data tidak lengkap!"]);
        exit;
    }

    // 3. Konfigurasi Email Penerima (GANTI EMAIL INI DENGAN EMAIL ADMIN)
    $to = "jayamotortasik@gmail.com";

    $subject = "Pendaftaran Reseller Baru: " . $nama;

    // 4. Isi Body Email
    $message = "Halo Admin BAJM,\n\n";
    $message .= "Ada pendaftar reseller baru dari website. Berikut detailnya:\n\n";
    $message .= "Nama Lengkap : " . $nama . "\n";
    $message .= "No. WhatsApp : " . $whatsapp . "\n";
    $message .= "Domisili     : " . $domisili . "\n";
    $message .= "Nama Toko    : " . ($toko ? $toko : "-") . "\n\n";
    $message .= "Segera hubungi via WhatsApp untuk konfirmasi.";

    // 5. Header Email (Agar tidak masuk spam & terlihat pengirimnya)
    // Disarankan menggunakan email domain sendiri jika ada (misal: no-reply@jayamotor.com)
    $headers = "From: Website Reseller Form <no-reply@jayamotortasik.com>\r\n";
    $headers .= "Reply-To: " . $to . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // 6. Kirim Email
    if (mail($to, $subject, $message, $headers)) {
        // Jika Berhasil
        echo json_encode(["status" => "success", "message" => "Email berhasil dikirim"]);
    } else {
        // Jika Gagal (Biasanya masalah konfigurasi server/hosting)
        echo json_encode(["status" => "error", "message" => "Gagal mengirim email. Server Error."]);
    }
} else {
    // Jika ada yang coba akses file ini langsung lewat browser (bukan POST)
    echo json_encode(["status" => "error", "message" => "Access Denied"]);
}
