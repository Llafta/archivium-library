<?php 
require 'config.php'; 
$query = mysqli_query($conn, "SELECT * FROM books");
$db_books = [];
while($row = mysqli_fetch_assoc($query)) {
    $db_books[] = [
        'id' => $row['book_id'],
        'title' => $row['title'],
        'author' => $row['author'],
        'category' => $row['category'],
        'img' => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=500", 
        'available' => ($row['stock'] > 0),
        'description' => "Stock left: " . $row['stock'] . " books. Grab it fast!"
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARCHIVIUM - Book Catalog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar" style="position: sticky; top: 0; z-index: 100;">
        <a href="index.php" class="logo-area" style="display: flex; align-items: center; gap: 12px; text-decoration: none; cursor: pointer;">
            <img src="IMG/Logo.png" alt="Logo ARCHIVIUM" style="height: 45px; width: auto; object-fit: contain;">
            
            <div style="font-weight: bold; font-size: 1.3rem; color: #ffffff; text-align: left; line-height: 1.2;">
                ARCHIVIUM <span style="font-weight: 400; font-size: 0.85rem; color: #DFF4FF; display: block;">INDEPENDENT LIBRARY</span>
            </div>
        </a>
        <a href="return.php" class="btn-nav">🔄 Return Book</a>
    </nav>
    <main class="container">
        <div class="header-title">
            <h1>Library Book Catalog</h1>
            <p>Find and borrow your favorite books easily</p>
        </div>
        <input type="text" class="search-bar" placeholder="🔍 Search book title, author, or ISBN...">
        <div class="filters">
            <button class="filter-btn active">All</button>
            <button class="filter-btn">Technology & Computer</button>
            <button class="filter-btn">Mathematics & Science</button>
            <button class="filter-btn">Literature & Fiction</button>
            <button class="filter-btn">Business and Economics</button>
        </div>
        <p style="margin-bottom: 15px; font-weight: 600;">Found <span id="total-buku">...</span> books</p>
        <div class="book-grid" id="book-container"></div>
    </main>

    <div class="modal-overlay" id="checkoutModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Borrowing Checkout</h3>
                <button class="close-btn" onclick="closeModal()">✖</button>
            </div>
            <div class="modal-body">
                <div class="modal-book-detail">
                    <img src="" id="modalImg" class="modal-book-img">
                    <div>
                        <span class="badge" id="modalCategory">Technology</span>
                        <h4 id="modalTitle" style="margin: 5px 0;">Book Title</h4>
                        <p id="modalAuthor" style="font-size: 0.85rem; color: #64748b;">Author</p>
                    </div>
                </div>
                <p id="modalDescription" style="font-size: 0.9rem; color: #475569; margin: 15px 0 20px; line-height: 1.6; border-left: 3px solid #3b82f6; padding-left: 12px; background: #f8fafc; padding-top: 10px; padding-bottom: 10px; border-radius: 0 8px 8px 0;"></p>
                <div class="date-row">
                    <div class="date-box pinjam">📅 Borrow Date<strong id="tglPinjam">...</strong></div>
                    <div class="date-box kembali">📅 Return Date<strong id="tglKembali">...</strong></div>
                </div>
                <div class="form-group">
                    <label># Student ID Number</label>
                    <input type="text" placeholder="Enter your Student ID">
                </div>
                <div class="form-group">
                    <label>👤 Full Name</label>
                    <input type="text" placeholder="Enter your full name">
                </div>
                <div style="background: #f8fafc; padding: 10px; border-radius: 8px; font-size: 0.8rem; color: #64748b; margin-bottom: 15px;">
                    ℹ️ Your Student ID and name will be used for automatic registration. Please ensure the data is correct.
                </div>
                <button class="btn-submit">Confirm Borrowing</button>
            </div>
        </div>
    </div>
    <footer style="text-align: center; padding: 30px 20px; color: #64748b; font-size: 0.9rem; margin-top: 50px; border-top: 1px solid #e2e8f0;">
        &copy; 2026 ARCHIVIUM Independent Library. All rights reserved.<br>
        <span style="font-size: 0.8rem;">Developed for Library Database System Project</span>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>const books = <?= json_encode($db_books); ?>;</script>
    <script src="script.js"></script>
</body>
</html>