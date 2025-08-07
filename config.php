<?php
// Menyimpan informasi database
$host = 'localhost';          // Alamat server database (biasanya localhost)
$dbname = 'sistem_apd';       // Nama database yang akan dipakai
$username = 'root';           // Username untuk login ke database
$password = '';               // Password untuk login ke database (kosong jika default di XAMPP)

// Coba sambungkan ke database
try {
    // Membuat koneksi ke database menggunakan PDO
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // Mengatur agar error ditampilkan jika terjadi masalah
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Jika berhasil, tidak akan menampilkan apa-apa (tapi koneksi tersimpan di $conn)
} catch(PDOException $e) {
    // Jika gagal, tampilkan pesan error dan hentikan program
    die("Koneksi database gagal: " . $e->getMessage());
}
?>
