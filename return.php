<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARCHIVIUM - Book Return</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar" style="position: sticky; top: 0; z-index: 100;">
        <a href="index.php" class="logo-area" style="display: flex; align-items: center; gap: 12px; text-decoration: none; cursor: pointer;">
            <img src="IMG/Logo.png" alt="Logo ARCHIVIUM" style="height: 45px; width: auto; object-fit: contain;">
            
            <div style="font-weight: bold; font-size: 1.3rem; color: white; text-align: left; line-height: 1.2;">
                ARCHIVIUM  <span style="font-weight: 400; font-size: 0.85rem; color: #DFF4FF; display: block;">INDEPENDENT LIBRARY</span>
            </div>
        </a>
        <a href="borrow.php" class="btn-nav">📖 Book Catalog</a>
    </nav>
    <main class="container">
        <div class="header-title">
            <h1>Book Return</h1>
            <p>Enter your Student ID to view your borrowed books</p>
        </div>
        <div class="return-card">
            <form action="return.php" method="GET">
                <label style="display: block; margin-bottom: 10px; font-weight: 600; color: #64748b;"># Student ID Number</label>
                <div class="input-group">
                    <input type="text" name="nim" placeholder="Enter your Student ID" required value="<?= isset($_GET['nim']) ? htmlspecialchars($_GET['nim']) : '' ?>">
                    <button type="submit" class="btn-search">🔍 Search</button>
                </div>
            </form>
        </div>
        <div id="hasilArea">
            <?php
            if (isset($_GET['nim'])) {
                require 'config.php';
                $nim = mysqli_real_escape_string($conn, $_GET['nim']);
                $query = mysqli_query($conn, "SELECT br.transaction_id, br.borrow_date, b.title, b.book_id 
                                              FROM borrowings br
                                              JOIN members m ON br.member_id = m.member_id
                                              JOIN books b ON br.book_id = b.book_id
                                              WHERE m.student_id = '$nim' AND br.status = 'Active'");
                
                if (mysqli_num_rows($query) > 0) {
                    echo '<div style="background: white; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0;">';
                    echo '<h3 style="margin-bottom: 15px; color: #0f172a;">Books currently borrowed by: ' . htmlspecialchars($nim) . '</h3>';
                    while ($row = mysqli_fetch_assoc($query)) {
                        echo '<div style="display: flex; gap: 15px; align-items: center; background: #f8fafc; padding: 15px; border-radius: 8px; margin-bottom: 10px;">';
                        echo '  <img src="https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=500" style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px;">';
                        echo '  <div style="flex: 1;">';
                        echo '      <h4 style="margin: 0 0 5px 0;">' . htmlspecialchars($row['title']) . '</h4>';
                        echo '      <p style="margin: 0; font-size: 0.85rem; color: #64748b;">Borrow Date: ' . $row['borrow_date'] . '</p>';
                        echo '  </div>';
                        echo '  <form action="proses_return.php" method="POST" style="margin:0;">';
                        echo '      <input type="hidden" name="transaction_id" value="' . $row['transaction_id'] . '">';
                        echo '      <input type="hidden" name="book_id" value="' . $row['book_id'] . '">';
                        echo '      <input type="hidden" name="nim" value="' . $nim . '">';
                        echo '      <button type="submit" style="background: #ef4444; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: bold;">Return</button>';
                        echo '  </form>';
                        echo '</div>';
                    }
                    echo '</div>';
                } else {
                    echo '<div class="empty-state"><div class="icon-circle" style="color: #10b981; background: #d1fae5;">✓</div><h2>All Clear!</h2><p style="color: #64748b; margin-top: 10px;">No active borrowings found for this ID.</p></div>';
                }
            } else {
            ?>
            <div class="empty-state">
                <div class="icon-circle">#</div>
                <h2>Enter your Student ID</h2>
                <p style="color: #64748b; margin-top: 10px;">Use the form above to search for books you are currently borrowing</p>
            </div>
            <?php } ?>
        </div>
    </main>
</body>
</html>