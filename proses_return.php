<?php
// proses_return.php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST['transaction_id']) || empty($_POST['book_id']) || empty($_POST['nim'])) {
        echo "<script>alert('Invalid return request.'); window.location.href='return.php';</script>";
        exit;
    }

    $transaction_id = mysqli_real_escape_string($conn, $_POST['transaction_id']);
    $book_id = mysqli_real_escape_string($conn, $_POST['book_id']);
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $redirect_nim = urlencode($nim);
    $tanggal_sekarang = date('Y-m-d');

    mysqli_begin_transaction($conn);

    try {
        $check_tx = mysqli_query($conn, "SELECT status FROM borrowings WHERE transaction_id = '$transaction_id' AND book_id = '$book_id' FOR UPDATE");
        if (!$check_tx || mysqli_num_rows($check_tx) === 0) {
            throw new Exception("Transaction not found.");
        }

        $tx_row = mysqli_fetch_assoc($check_tx);
        if ($tx_row['status'] !== 'Active') {
            throw new Exception("This transaction has already been completed.");
        }

        $update_return = mysqli_query($conn, "UPDATE borrowings SET status = 'Completed', return_date = '$tanggal_sekarang' WHERE transaction_id = '$transaction_id' AND status = 'Active'");
        if (!$update_return || mysqli_affected_rows($conn) === 0) {
            throw new Exception("Failed to update borrowing status.");
        }

        $update_stock = mysqli_query($conn, "UPDATE books SET stock = stock + 1 WHERE book_id = '$book_id'");
        if (!$update_stock || mysqli_affected_rows($conn) === 0) {
            throw new Exception("Failed to update book stock.");
        }

        mysqli_commit($conn);
        header("Location: return.php?nim=$redirect_nim&status=success");
        exit;
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $message = urlencode($e->getMessage());
        header("Location: return.php?nim=$redirect_nim&status=error&msg=$message");
        exit;
    }
}
?>