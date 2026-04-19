// script.js
// Otak Front-End lu. Kalau ini error, tombol lu pada mati rasa.

document.addEventListener('DOMContentLoaded', () => {
    // 1. Fitur Search Bar Instan (Client-Side)
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase();
            const cards = document.querySelectorAll('.book-card');
            
            cards.forEach(card => {
                const title = card.querySelector('.book-title').innerText.toLowerCase();
                const author = card.querySelector('.book-author').innerText.toLowerCase();
                if (title.includes(query) || author.includes(query)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }

    // 2. Fitur AJAX Modal Peminjaman
    const pinjamForm = document.getElementById('pinjamForm');
    if (pinjamForm) {
        pinjamForm.addEventListener('submit', function(e) {
            e.preventDefault(); // Cegah halaman reload (kuno ngab!)
            
            const submitBtn = pinjamForm.querySelector('button[type="submit"]');
            submitBtn.innerText = "Memproses...";
            submitBtn.disabled = true;

            const formData = new FormData(this);

            fetch('proses_pinjam.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    alert('🎉 Yey! ' + data.message);
                    location.reload(); // Refresh buat update stok buku
                } else {
                    alert('🚨 Waduh Error: ' + data.message);
                    submitBtn.innerText = "Proses Peminjaman";
                    submitBtn.disabled = false;
                }
            })
            .catch(error => {
                alert('Server XAMPP lu ngambek nih kayaknya.');
                console.error(error);
            });
        });
    }
});

// Fungsi buka-tutup Modal Checkout
const modal = document.getElementById("checkoutModal");
function openModal(bookId, bookTitle) {
    document.getElementById("modalBookId").value = bookId;
    document.getElementById("modalBookTitle").innerText = bookTitle;
    modal.style.display = "flex";
}
function closeModal() {
    modal.style.display = "none";
}
window.onclick = function(event) {
    if (event.target == modal) { modal.style.display = "none"; }
}

// Fungsi AJAX buat ngembaliin buku (di halaman return.php)
function kembalikanBuku(transactionId, bookId, nim) {
    if(!confirm("Yakin mau balikin buku ini? Jangan bohong ya!")) return;

    const formData = new FormData();
    formData.append('transaction_id', transactionId);
    formData.append('book_id', bookId);

    fetch('proses_return.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            alert('✅ ' + data.message);
            window.location.href = 'return.php?nim=' + nim; // Refresh tabel doang
        } else {
            alert('❌ Gagal ngab: ' + data.message);
        }
    });
}

