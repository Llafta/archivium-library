<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARCHIVIUM - Book Return</title>
    <link rel="stylesheet" href="Assets/style.css">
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
            <form action="return.php" method="GET" autocomplete="off">
                <label style="display: block; margin-bottom: 10px; font-weight: 600; color: #64748b;">Student ID Number</label>
                <div class="input-group">
                    <input type="text" name="nim" placeholder="Enter your Student ID" required autocomplete="off" value="<?= isset($_GET['nim']) ? htmlspecialchars($_GET['nim']) : '' ?>">
                    <button type="submit" class="btn-search">🔍 Search</button>
                </div>
            </form>
        </div>
        <div id="hasilArea">
            <?php
            if (isset($_GET['nim'])) {
                require 'config.php';
                $nim = mysqli_real_escape_string($conn, $_GET['nim']);
                $query = mysqli_query($conn, "SELECT br.transaction_id, br.borrow_date, br.due_date, b.title, b.book_id, m.full_name
                                              FROM borrowings br
                                              JOIN members m ON br.member_id = m.member_id
                                              JOIN books b ON br.book_id = b.book_id
                                              WHERE m.student_id = '$nim' AND br.status = 'Active'");

                if (mysqli_num_rows($query) > 0) {
                    $borrowings = [];
                    $overdue_count = 0;
                    $today = date('Y-m-d');

                    while ($row = mysqli_fetch_assoc($query)) {
                        $is_overdue = !empty($row['due_date']) && ($row['due_date'] < $today);
                        if ($is_overdue) {
                            $overdue_count++;
                        }
                        $row['is_overdue'] = $is_overdue;
                        $borrowings[] = $row;
                    }

                    $student_name = htmlspecialchars($borrowings[0]['full_name']);
                    $active_count = count($borrowings);

                    echo '<div style="background: #eef2ff; border: 1px solid #c7d2fe; color: #3730a3; padding: 14px 18px; border-radius: 12px; margin-bottom: 14px;">';
                    echo '  <strong>Welcome back, ' . $student_name . '.</strong> You have <strong>' . $active_count . ' active borrowing(s)</strong>.';
                    if ($overdue_count > 0) {
                        echo ' <span style="color: #b91c1c; font-weight: 700;">' . $overdue_count . ' overdue.</span>';
                    }
                    echo '</div>';

                    echo '<div style="background: white; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0;">';
                    foreach ($borrowings as $row) {
                        $status_label = $row['is_overdue'] ? 'Overdue' : 'On Time';
                        $status_style = $row['is_overdue']
                            ? 'background:#fee2e2; color:#b91c1c; border:1px solid #fecaca;'
                            : 'background:#dcfce7; color:#166534; border:1px solid #bbf7d0;';

                        echo '<div style="display: flex; gap: 15px; align-items: center; background: #f8fafc; padding: 15px; border-radius: 10px; margin-bottom: 12px; border: 1px solid #e2e8f0;">';
                        echo '  <img src="https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=500" alt="Book Cover" style="width: 55px; height: 78px; object-fit: cover; border-radius: 6px;">';
                        echo '  <div style="flex: 1;">';
                        echo '      <h4 style="margin: 0 0 6px 0; color: #0f172a;">' . htmlspecialchars($row['title']) . '</h4>';
                        echo '      <p style="margin: 0; font-size: 0.85rem; color: #64748b;">Borrow Date: ' . htmlspecialchars($row['borrow_date']) . '</p>';
                        echo '      <p style="margin: 3px 0 0; font-size: 0.85rem; color: #64748b;">Due Date: ' . htmlspecialchars($row['due_date'] ?? '-') . '</p>';
                        echo '  </div>';
                        echo '  <span style="padding: 6px 10px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; ' . $status_style . '">' . $status_label . '</span>';
                        echo '  <form action="proses_return.php" method="POST" style="margin:0;">';
                        echo '      <input type="hidden" name="transaction_id" value="' . htmlspecialchars($row['transaction_id']) . '">';
                        echo '      <input type="hidden" name="book_id" value="' . htmlspecialchars($row['book_id']) . '">';
                        echo '      <input type="hidden" name="nim" value="' . htmlspecialchars($nim) . '">';
                        echo '      <button type="submit" style="background: #ef4444; color: white; border: none; padding: 10px 18px; border-radius: 8px; cursor: pointer; font-weight: 600;">Return</button>';
                        echo '  </form>';
                        echo '</div>';
                    }
                    echo '</div>';
                } else {
                    echo '<div class="empty-state"><div class="icon-circle" style="color: #10b981; background: #d1fae5;">🥳</div><h2>All Clear!</h2><p style="color: #64748b; margin-top: 10px;">No active books to return for this Student ID.</p></div>';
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const urlParams = new URLSearchParams(window.location.search);
            const status = urlParams.get('status');
            const msg = urlParams.get('msg');

            if (status === 'success') {
                Swal.fire({
                    title: 'Return Successful!',
                    text: 'Thank you for returning the book.',
                    imageUrl: 'IMG/Right.png', // Maskot sukses lu
                    imageWidth: 120,
                    confirmButtonColor: '#4A5FA8'
                }).then(() => {
                    // Bersihin URL biar pas direfresh gak muncul terus
                    window.history.replaceState(null, null, window.location.pathname + '?nim=<?= isset($_GET["nim"]) ? htmlspecialchars($_GET["nim"]) : "" ?>');
                });
            } else if (status === 'error') {
                Swal.fire({
                    title: 'Return Failed!',
                    text: decodeURIComponent(msg || 'Something went wrong.'),
                    imageUrl: 'IMG/Wrong.png', // Maskot gagal lu
                    imageWidth: 120,
                    confirmButtonColor: '#ef4444'
                }).then(() => {
                    window.history.replaceState(null, null, window.location.pathname + '?nim=<?= isset($_GET["nim"]) ? htmlspecialchars($_GET["nim"]) : "" ?>');
                });
            }
        });
    </script>
</body>
</html>