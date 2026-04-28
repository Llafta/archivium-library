<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARCHIVIUM  - Independent Library</title>
    <link rel="stylesheet" href="Assets/style.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background-color: #f8fafc; }
        .hero-section { height: 80vh; display: flex; align-items: center; justify-content: center; text-align: center; background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.9)), url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=1200'); background-size: cover; background-position: center; background-attachment: fixed; color: white; padding: 20px; }
        .hero-content h1 { font-size: 4rem; margin-bottom: 15px; }
        .hero-content p { font-size: 1.2rem; max-width: 600px; margin: 0 auto 40px; color: #cbd5e1; line-height: 1.6; }
        .btn-main { background-color: #3b82f6; color: white; padding: 15px 40px; border-radius: 30px; text-decoration: none; font-weight: bold; font-size: 1.1rem; transition: 0.3s; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4); }
        .btn-main:hover { background-color: #2563eb; transform: translateY(-3px); }
        .section-container { padding: 80px 5%; max-width: 1200px; margin: 0 auto; }
        .section-title { text-align: center; font-size: 2.5rem; color: #0f172a; margin-bottom: 50px; }
        .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 50px; align-items: center; }
        .about-text h2 { font-size: 2rem; color: #0f172a; margin-bottom: 20px; }
        .about-text p { font-size: 1.1rem; color: #64748b; line-height: 1.8; margin-bottom: 15px; }
        .about-img { width: 100%; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); object-fit: cover; height: 400px; }
        .steps-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; }
        .step-card { background: white; padding: 40px 30px; border-radius: 15px; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: 0.3s; border: 1px solid #e2e8f0; }
        .step-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .step-icon { font-size: 3rem; margin-bottom: 20px; }
        .step-card h3 { color: #0f172a; margin-bottom: 15px; }
        .step-card p { color: #64748b; line-height: 1.6; }
        .rules-section { background-color: #0f172a; color: white; padding: 60px 5%; text-align: center; margin-top: 50px; }
        .rules-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 30px; max-width: 1000px; margin: 40px auto 0; }
        .rule-item { padding: 20px; }
        .rule-item h4 { font-size: 1.2rem; color: #3b82f6; margin-bottom: 10px; }
    </style>
</head>
<body>
    <nav class="navbar" style="position: sticky; top: 0; z-index: 100;">
        <a href="index.php" style="display: flex; align-items: center; gap: 12px; text-decoration: none; cursor: pointer;">
            <img src="IMG/Logo.png" alt="Logo ARCHIVIUM" style="height: 45px; width: auto; object-fit: contain;">
            
            <div style="font-weight: bold; font-size: 1.3rem; color: white; text-align: left; line-height: 1.2;">
                ARCHIVIUM  <span style="font-weight: 400; font-size: 0.85rem; color: #DFF4FF; display: block;">INDEPENDENT LIBRARY</span>
            </div>
        </a>
    </nav>
    <header class="hero-section">
        <div class="hero-content">
            <h1>Library Management System</h1>
            <p>Browse available collections, borrow books online, and manage returns in one place.</p>
            <a href="borrow.php" class="btn-main">Start Borrowing</a>
        </div>
    </header>
    <section class="section-container">
        <div class="about-grid">
            <div class="about-text">
                <h2>About This System</h2>
                <p>ARCHIVIUM is a web-based library borrowing system developed for academic use. It helps students browse the catalog, register borrowings, and complete returns with clear records.</p>
                <p>The application is designed for a database course project, focusing on practical circulation features that can be tested directly in a campus environment.</p>
                <ul style="color: #64748b; line-height: 1.8; margin-top: 20px; padding-left: 20px;">
                    <li>📚 Search books by title, author, and category</li>
                    <li>📝 Register borrowing using Student ID and full name</li>
                    <li>🔄 Process returns and keep stock availability updated</li>
                </ul>
            </div>
            <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?w=800" alt="Library Interior" class="about-img">
        </div>
    </section>
    <section class="section-container" style="padding-top: 0;">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px;">
            <div>
                <h2 style="font-size: 2.5rem; color: #0f172a; margin: 0;">Featured Catalog</h2>
                <p style="color: #64748b; margin-top: 10px; font-size: 1.1rem;">Example books displayed from the current catalog database.</p>
            </div>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 30px;">
            <div style="background: white; padding: 20px; border-radius: 16px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; transition: 0.3s; cursor: pointer;" onclick="window.location.href='borrow.php'">
                <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=500" alt="New Book" style="width: 100%; height: 260px; object-fit: cover; border-radius: 10px; margin-bottom: 15px;">
                <span style="background: #dbeafe; color: #1e40af; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold;">Web Application Development</span>
                <h4 style="margin: 15px 0 5px; color: #0f172a; font-size: 1.2rem;">PHP Functions</h4>
                <p style="margin: 0; color: #64748b; font-size: 0.95rem;">WILLIEM</p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 16px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; transition: 0.3s; cursor: pointer;" onclick="window.location.href='borrow.php'">
                <img src="https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=500" alt="New Book" style="width: 100%; height: 260px; object-fit: cover; border-radius: 10px; margin-bottom: 15px;">
                <span style="background: #fce7f3; color: #be185d; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold;">Linear Algebra</span>
                <h4 style="margin: 15px 0 5px; color: #0f172a; font-size: 1.2rem;">Inverses</h4>
                <p style="margin: 0; color: #64748b; font-size: 0.95rem;">Hendra Jayanto</p>
            </div>
            <div style="background: white; padding: 20px; border-radius: 16px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; transition: 0.3s; cursor: pointer;" onclick="window.location.href='borrow.php'">
                <img src="https://imgs.search.brave.com/4nDF2xSCsdM1sVdLrGNDGxOJ0jUtaeemV2Pd85OcD50/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9tZWRp/YS5pc3RvY2twaG90/by5jb20vaWQvMjE2/Mjg4NzMxNC9waG90/by9yZWxhdGlvbmFs/LWRhdGFiYXNlLXRh/Ymxlcy13aXRoLXNl/cnZlci1yb29tLWJh/Y2tncm91bmQtY29u/Y2VwdC1vZi1kYXRh/YmFzZS1kaWFncmFt/LWRhdGFiYXNlLmpw/Zz9zPTYxMng2MTIm/dz0wJms9MjAmYz1X/a3N3dmZkV1pZMU1G/bWtGY3pmSjhyN3dR/ZGJOM2hzMFpRdUlh/b2xLYU4wPQ" alt="New Book" style="width: 100%; height: 260px; object-fit: cover; border-radius: 10px; margin-bottom: 15px;">
                <span style="background: #fef08a; color: #854d0e; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold;">Database System</span>
                <h4 style="margin: 15px 0 5px; color: #0f172a; font-size: 1.2rem;">SQL join practice</h4>
                <p style="margin: 0; color: #64748b; font-size: 0.95rem;">RIKIP GINANJAR</p>
            </div>
        </div>
    </section>
    <section class="section-container" style="background-color: #f1f5f9; border-radius: 30px; padding-top: 60px; padding-bottom: 60px;">
        <h2 class="section-title">How the Borrowing Flow Works</h2>
        <div class="steps-grid" style="grid-template-columns: repeat(4, minmax(0, 1fr));">
            <div class="step-card"><div class="step-icon">🔍</div><h3>1. Search the Catalog</h3><p>Find available books using keywords or category filters.</p></div>
            <div class="step-card"><div class="step-icon">🖱️</div><h3>2. Submit Borrowing</h3><p>Open a book card, then enter your Student ID and full name.</p></div>
            <div class="step-card"><div class="step-icon">📅</div><h3>3. Borrowing Recorded</h3><p>The transaction is saved and the return schedule is set to 14 days.</p></div>
            <div class="step-card"><div class="step-icon">🔄</div><h3>4. Complete Return</h3><p>Use the Return Book page to finalize the transaction and restore stock.</p></div>
        </div>
    </section>
    <section class="rules-section">
        <h2>Borrowing Policy</h2>
        <div class="rules-grid">
            <div class="rule-item"><h4>⏳ Limit</h4><p style="color: #cbd5e1;">Max 3 books per student.</p></div>
            <div class="rule-item"><h4>⏱️ Duration</h4><p style="color: #cbd5e1;">Each borrowing period is 14 days.</p></div>
            <div class="rule-item"><h4>⚠️ Late Returns</h4><p style="color: #cbd5e1;">Late returns may receive penalties based on campus rules.</p></div>
        </div>
    </section>
    <footer style="text-align: center; padding: 30px; color: #64748b; background-color: #f8fafc; border-top: 1px solid #e2e8f0;">
        &copy; 2026 ARCHIVIUM Independent Library System.<br><span style="font-size: 0.8rem; margin-top: 10px; display: inline-block;">Academic Project - Database Systems Course</span>
    </footer>
</body>
</html>