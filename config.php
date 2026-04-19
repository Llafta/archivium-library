<?php
// config.php
// File ini ibarat nyawa. Kalau XAMPP lu mati, file ini bakal nangis.
$host = "localhost";
$user = "root";       // Default XAMPP biasanya root
$pass = "";           // Default XAMPP biasanya kosong
$db   = "library_db"; // Pastiin nama database di phpMyAdmin lu sama persis!

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    // Kalau error, balikin JSON biar AJAX lu nggak bingung bacanya
    die(json_encode(["status" => "error", "message" => "Koneksi Database modar ngab: " . mysqli_connect_error()]));
}
?>