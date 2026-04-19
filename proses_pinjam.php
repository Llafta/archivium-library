<?php
// proses_pinjam.php
// Script belakang layar buat nyatet ke database. Nggak keliatan user.
require 'config.php';
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $book_id = mysqli_real_escape_string($conn, $_POST['book_id']);
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);

    // Cek dulu stoknya, jangan-jangan keduluan dipinjem orang lain pas lagi ngisi form
    $cek_stok = mysqli_query($conn, "SELECT stock FROM books WHERE book_id = '$book_id'");
    $stok_buku = mysqli_fetch_assoc($cek_stok)['stock'];
    
    if($stok_buku <= 0) {
        echo json_encode(["status" => "error", "message" => "Telat bos! Bukunya keburu habis."]);
        exit;
    }

    // Cek apakah member udah pernah minjem sebelumnya (NIM udah ada di DB?)
    $cek_member = mysqli_query($conn, "SELECT member_id FROM members WHERE student_id = '$student_id'");
    
    if (mysqli_num_rows($cek_member) > 0) {
        $row = mysqli_fetch_assoc($cek_member);
        $member_id = $row['member_id'];
    } else {
        // Kalau belum ada, kita buatin ID baru buat dia
        mysqli_query($conn, "INSERT INTO members (full_name, student_id) VALUES ('$full_name', '$student_id')");
        $member_id = mysqli_insert_id($conn);
    }

    $tanggal_sekarang = date('Y-m-d');
    
    // Mulai eksekusi dosa (eh, transaksi)
    $insert_borrow = mysqli_query($conn, "INSERT INTO borrowings (book_id, member_id, borrow_date, status) VALUES ('$book_id', '$member_id', '$tanggal_sekarang', 'Active')");
    $update_stock = mysqli_query($conn, "UPDATE books SET stock = stock - 1 WHERE book_id = '$book_id'");

    if($insert_borrow && $update_stock) {
        echo json_encode(["status" => "success", "message" => "Buku berhasil dipinjam. Jangan lupa dibalikin!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal nulis ke database. Hubungi admin."]);
    }
}
?>