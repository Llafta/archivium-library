<?php
// proses_pinjam.php
require 'config.php';
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. VALIDASI BACKEND
    if (empty($_POST['book_id']) || empty($_POST['student_id']) || empty($_POST['full_name'])) {
        echo json_encode(["status" => "error", "message" => "All fields are required!"]);
        exit;
    }

    // 2. NIM Format Validation (Must be exactly 12 digits)
    if (!preg_match('/^[0-9]{12}$/', $_POST['student_id'])) {
        echo json_encode(["status" => "error", "message" => "Invalid Student ID! Must be exactly 12 digits."]);
        exit;
    }

    $book_id = mysqli_real_escape_string($conn, $_POST['book_id']);
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $tanggal_sekarang = date('Y-m-d');
    
    // Hitung due_date 14 hari dari sekarang
    $due_date = date('Y-m-d', strtotime($tanggal_sekarang . ' + 14 days'));

    // 2. MULAI TRANSACTION
    mysqli_begin_transaction($conn);

    try {
        // 3. ATOMIC UPDATE
        $update_stok = mysqli_query($conn, "UPDATE books SET stock = stock - 1 WHERE book_id = '$book_id' AND stock > 0");
        
        if (mysqli_affected_rows($conn) == 0) {
            throw new Exception("Too late! Someone else just grabbed the last copy.");
        }

        // 4. CEK & INSERT MEMBER
        $cek_member = mysqli_query($conn, "SELECT member_id FROM members WHERE student_id = '$student_id'");
        if (mysqli_num_rows($cek_member) > 0) {
            $member_id = mysqli_fetch_assoc($cek_member)['member_id'];
        } else {
            mysqli_query($conn, "INSERT INTO members (full_name, student_id) VALUES ('$full_name', '$student_id')");
            $member_id = mysqli_insert_id($conn);
        }

        // 5. INSERT KE BORROWINGS DENGAN DUE DATE
        $query_borrow = "INSERT INTO borrowings (book_id, member_id, borrow_date, due_date, status) 
                         VALUES ('$book_id', '$member_id', '$tanggal_sekarang', '$due_date', 'Active')";
        
        if (!mysqli_query($conn, $query_borrow)) {
            throw new Exception("Failed to record borrowing transaction.");
        }

        mysqli_commit($conn);
        echo json_encode(["status" => "success", "message" => "Transaction saved successfully! Please return by $due_date."]);

    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>  