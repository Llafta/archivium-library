<?php
// proses_return.php
// Script belakang layar buat lunasin pinjaman
require 'config.php';
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $transaction_id = mysqli_real_escape_string($conn, $_POST['transaction_id']);
    $book_id = mysqli_real_escape_string($conn, $_POST['book_id']);

    $tanggal_sekarang = date('Y-m-d');

    // Ubah status jadi Completed dan balikin jumlah stoknya ke rak
    $update_borrow = mysqli_query($conn, "UPDATE borrowings SET status = 'Completed', return_date = '$tanggal_sekarang' WHERE transaction_id = '$transaction_id'");
    $update_stock = mysqli_query($conn, "UPDATE books SET stock = stock + 1 WHERE book_id = '$book_id'");

    if($update_borrow && $update_stock) {
        echo json_encode(["status" => "success", "message" => "Buku berhasil masuk rak lagi. Terimakasih orang baik!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal update database."]);
    }
}
?>