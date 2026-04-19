<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LIBRA - Katalog Mandiri</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <a href="index.php" class="brand-wrapper">
            
            <div class="brand-icon-box">
                <img src="logo_lu_nanti_disini.png" alt="Logo" id="myLogo">
            </div>

            <div class="brand-text">
                <span class="brand-title">LIBRA</span>
                <span class="brand-subtitle">PERPUSTAKAAN MANDIRI</span>
            </div>
        </a>

        <a href="return.php" class="btn-return">Kembalikan Buku</a>
    </nav>

    <!-- Header & Search -->
    <div class="header-section">
        <h1>Katalog Buku Perpustakaan</h1>
        <div class="search-container">
            <span class="search-icon">🔍</span>
            <input type="text" id="searchInput" class="search-bar" placeholder="Cari judul buku atau penulis...">
        </div>
        
        <div class="categories">
            <button class="btn-cat active">Semua</button>
            <button class="btn-cat">Linear Algebra</button>
            <button class="btn-cat">Web App Dev</button>
            <button class="btn-cat">Comp Architecture</button>
            <button class="btn-cat">Database System</button>
            <button class="btn-cat">OOP & Visual Prog</button>
            <button class="btn-cat">Economic Survival</button>
        </div>
    </div>

    <main class="container">
        <div class="book-grid">
            
            <div class="book-card">
                <div class="book-cover" style="background-color: #E2E8F0; font-size: 40px;">🧮</div>
                <span class="book-badge">Linear Algebra</span>
                <h3 class="book-title">Aljabar Linear Elementer & Matriks</h3>
                <p class="book-author">Howard Anton • Stok: 5</p>
                <button class="btn-pinjam" onclick="openModal(1, 'Aljabar Linear Elementer & Matriks')">PINJAM BUKU</button>
            </div>

            <div class="book-card">
                <div class="book-cover" style="background-color: #E2E8F0; font-size: 40px;">🌐</div>
                <span class="book-badge">Web App Dev</span>
                <h3 class="book-title">Mastering Native PHP & MySQL</h3>
                <p class="book-author">Luke Welling • Stok: 3</p>
                <button class="btn-pinjam" onclick="openModal(2, 'Mastering Native PHP & MySQL')">PINJAM BUKU</button>
            </div>

            <div class="book-card">
                <div class="book-cover" style="background-color: #E2E8F0; font-size: 40px;">💻</div>
                <span class="book-badge">Comp Architecture</span>
                <h3 class="book-title">Arsitektur Komputer Modern</h3>
                <p class="book-author">William Stallings • Stok: 0</p>
                <button class="btn-pinjam" disabled>STOK HABIS</button>
            </div>

            <div class="book-card">
                <div class="book-cover" style="background-color: #E2E8F0; font-size: 40px;">🗄️</div>
                <span class="book-badge">Database System</span>
                <h3 class="book-title">Database System Concepts (Silberschatz)</h3>
                <p class="book-author">Abraham S. • Stok: 2</p>
                <button class="btn-pinjam" onclick="openModal(4, 'Database System Concepts')">PINJAM BUKU</button>
            </div>

            <div class="book-card">
                <div class="book-cover" style="background-color: #E2E8F0; font-size: 40px;">🎮</div>
                <span class="book-badge">OOP & Visual Prog</span>
                <h3 class="book-title">Pemrograman C# untuk Pemula & Unity</h3>
                <p class="book-author">Budi Raharjo • Stok: 7</p>
                <button class="btn-pinjam" onclick="openModal(5, 'Pemrograman C# untuk Pemula')">PINJAM BUKU</button>
            </div>

            <div class="book-card">
                <div class="book-cover" style="background-color: #E2E8F0; font-size: 40px;">📈</div>
                <span class="book-badge">Economic Survival</span>
                <h3 class="book-title">Gen-AI & Persiapan Magang Anak IT</h3>
                <p class="book-author">PresUniv Press • Stok: 10</p>
                <button class="btn-pinjam" onclick="openModal(6, 'Gen-AI & Persiapan Magang Anak IT')">PINJAM BUKU</button>
            </div>
        </div>
    </main>

    <!-- Rak Buku -->
    <main class="container">
        <div class="book-grid">
            <?php
            // Ambil semua buku dari database lu
            $query = mysqli_query($conn, "SELECT * FROM books ORDER BY title ASC");
            while ($row = mysqli_fetch_assoc($query)) {
                $isKosong = ($row['stock'] <= 0);
            ?>
            <div class="book-card">
                <div class="book-cover">
                    <span>📚 Cover Buku</span>
                </div>
                <span class="book-badge"><?= htmlspecialchars($row['category']) ?></span>
                <h3 class="book-title"><?= htmlspecialchars($row['title']) ?></h3>
                <p class="book-author"><?= htmlspecialchars($row['author']) ?> • Stok: <?= $row['stock'] ?></p>
                
                <?php if($isKosong): ?>
                    <button class="btn-pinjam" disabled>STOK HABIS</button>
                <?php else: ?>
                    <!-- Kirim ID dan Judul ke JS buat nampilin Modal -->
                    <button class="btn-pinjam" onclick="openModal(<?= $row['book_id'] ?>, '<?= addslashes($row['title']) ?>')">PINJAM BUKU</button>
                <?php endif; ?>
            </div>
            <?php } ?>
        </div>
    </main>

    <!-- Modal Kiosk Peminjaman -->
    <div id="checkoutModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 style="color: var(--libra-navy);">Detail Peminjaman</h2>
                <span class="close-btn" onclick="closeModal()">&times;</span>
            </div>
            
            <p style="color: var(--teks-redup); margin-bottom: 8px;">Anda akan meminjam:</p>
            <h3 id="modalBookTitle" style="color: var(--libra-primary); margin-bottom: 24px;"></h3>
            
            <form id="pinjamForm">
                <input type="hidden" name="book_id" id="modalBookId">
                <div class="form-group">
                    <label>NIM / ID Mahasiswa</label>
                    <input type="text" name="student_id" required placeholder="Contoh: 1130021">
                </div>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="full_name" required placeholder="Sesuai KTP woy!">
                </div>
                <button type="submit" class="btn-pinjam" style="margin-top: 16px;">Proses Peminjaman</button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>