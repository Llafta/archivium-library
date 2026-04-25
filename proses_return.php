<?php
// proses_return.php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $transaction_id = mysqli_real_escape_string($conn, $_POST['transaction_id']);
    $book_id = mysqli_real_escape_string($conn, $_POST['book_id']);
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);

    $tanggal_sekarang = date('Y-m-d');
    mysqli_query($conn, "UPDATE borrowings SET status = 'Completed', return_date = '$tanggal_sekarang' WHERE transaction_id = '$transaction_id'");
    mysqli_query($conn, "UPDATE books SET stock = stock + 1 WHERE book_id = '$book_id'");

    echo "<script>alert('Book successfully returned. Thank you!'); window.location.href='return.php?nim=$nim';</script>";
}
?>