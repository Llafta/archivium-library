<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian - LIBRA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="logo">LIBRA PERPUSTAKAAN MANDIRI</a>
        <a href="index.php" class="btn-return" style="background-color: var(--libra-ice); color: var(--libra-primary);">Batal & Kembali</a>
    </nav>

    <div class="header-section">
        <h1>Pengembalian Buku</h1>
        <p style="color: var(--teks-redup);">Masukkan NIM Anda untuk melihat daftar buku yang dipinjam.</p>
    </div>

    <main class="container">
        <!-- Form Cari Data Pinjaman -->
        <div class="return-card">
            <form action="return.php" method="GET">
                <div class="form-group">
                    <label>NIM Mahasiswa:</label>
                    <input type="text" name="nim" required placeholder="Contoh: 1130021" value="<?= isset($_GET['nim']) ? htmlspecialchars($_GET['nim']) : '' ?>">
                </div>
                <button type="submit" class="btn-pinjam">Cari Data Pinjaman</button>
            </form>
        </div>

        <?php
        if (isset($_GET['nim'])) {
            $nim = mysqli_real_escape_string($conn, $_GET['nim']);
            // Join 3 tabel ala dewa SQL
            $query = mysqli_query($conn, "
                SELECT br.transaction_id, br.borrow_date, b.title, b.book_id 
                FROM borrowings br
                JOIN members m ON br.member_id = m.member_id
                JOIN books b ON br.book_id = b.book_id
                WHERE m.student_id = '$nim' AND br.status = 'Active'
            ");
            
            if (mysqli_num_rows($query) > 0) {
        ?>
            <table class="return-table">
                <tr>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th style="width: 150px; text-align: center;">Aksi</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                <tr>
                    <td><strong><?= htmlspecialchars($row['title']) ?></strong></td>
                    <td><?= $row['borrow_date'] ?></td>
                    <td style="text-align: center;">
                        <button class="btn-balikin" onclick="kembalikanBuku(<?= $row['transaction_id'] ?>, <?= $row['book_id'] ?>, '<?= $nim ?>')">Kembalikan</button>
                    </td>
                </tr>
                <?php } ?>
            </table>
        <?php
            } else {
                echo "<p style='text-align:center; padding: 40px; background: white; border-radius: 12px;'>Keren ngab! Anda tidak punya tanggungan buku yang belum dikembalikan.</p>";
            }
        }
        ?>
    </main>

    <script src="script.js"></script>
</body>
</html>