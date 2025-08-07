<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $name = strip_tags(trim($_POST["name"]));
    $name = str_replace(array("\r","\n"),array(" "," "),$name);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $department = trim($_POST["department"]);
    $message = trim($_POST["message"]);

    // Validasi
    if (empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Oops! Ada masalah dengan pengisian form Anda. Silakan lengkapi form dan coba lagi.";
        exit;
    }

    // Email penerima (ganti dengan email Anda)
    $recipient = "killuazoldyck1177@gmail.com";
    
    // Subject email
    $subject = "Pesan baru dari $name - Form Kontak APD Manager";
    
    // Isi email
    $email_content = "Nama: $name\n";
    $email_content .= "Email: $email\n";
    $email_content .= "Departemen: $department\n\n";
    $email_content .= "Pesan:\n$message\n";
    
    // Header email
    $email_headers = "From: $name <$email>";

    // Kirim email
    if (mail($recipient, $subject, $email_content, $email_headers)) {
        http_response_code(200);
        echo "Terima kasih! Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.";
    } else {
        http_response_code(500);
        echo "Oops! Terjadi kesalahan dan pesan Anda tidak dapat dikirim.";
    }

} else {
    http_response_code(403);
    echo "Ada masalah dengan pengiriman form Anda, silakan coba lagi.";
}
?>