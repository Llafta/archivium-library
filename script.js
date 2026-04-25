// --- script.js ---
// Make sure 'books' data is already fetched from PHP before this runs

const bookContainer = document.getElementById('book-container');
const filterButtons = document.querySelectorAll('.filter-btn');
const searchBar = document.querySelector('.search-bar'); 

if(bookContainer && typeof books !== 'undefined') {
    
    // 1. Main Function to Render Books
    function renderBooks(booksToDisplay) {
        bookContainer.innerHTML = ''; 
        document.getElementById('total-buku').innerText = booksToDisplay.length;

        // If no books are found
        if (booksToDisplay.length === 0) {
            bookContainer.innerHTML = `
                <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px;">
                    <span style="font-size: 4rem;">🧐</span>
                    <h3 style="color: #475569; margin-top: 15px;">Oops, book not found!</h3>
                    <p style="color: #94a3b8;">Try searching with a different title, author, or category.</p>
                </div>
            `;
            return; 
        }

        // Generate book cards
        booksToDisplay.forEach(book => {
            const card = document.createElement('div');
            card.className = 'book-card';
            
            // Dark overlay if out of stock
            const overlay = book.available ? '' : '<div style="position: absolute; top:0; left:0; width:100%; height:200px; background:rgba(0,0,0,0.6); display:flex; justify-content:center; align-items:center;"><span style="background:#ef4444; color:white; padding:5px 15px; border-radius:20px; font-weight:bold;">Unavailable</span></div>';

            card.innerHTML = `
                <div style="position: relative;">
                    <img src="${book.img}" class="book-img" alt="Book Cover">
                    ${overlay}
                </div>
                <div class="book-info">
                    <span class="badge">${book.category || 'Uncategorized'}</span>
                    <h3 class="book-title">${book.title}</h3>
                    <p class="book-author">${book.author}</p>
                    <p style="font-size: 0.85rem; color: #475569; margin-top: 10px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5;">
                        ${book.description}
                    </p>
                </div>
            `;
            
            // Only clickable if stock is available
            if(book.available) { 
                card.onclick = () => openModal(book); 
            }
            bookContainer.appendChild(card);
        });
    }

    // Initial render on page load
    renderBooks(books);

    // 2. The "Magic" Category Filter (Crash-Proof)
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Move active state
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Clear search bar when using category buttons
            if (searchBar) searchBar.value = ''; 
            
            const selectedCategory = this.innerText.trim().toLowerCase();
            
            if (selectedCategory === 'all') { 
                renderBooks(books); 
            } else { 
                // MAGIC: Search in category OR title, with fallback for NULL data
                const filteredBooks = books.filter(book => {
                    const bookCat = book.category ? book.category.toLowerCase() : '';
                    const bookTitle = book.title ? book.title.toLowerCase() : '';
                    
                    return bookCat.includes(selectedCategory) || bookTitle.includes(selectedCategory);
                });
                renderBooks(filteredBooks); 
            }
        });
    });

    // 3. Search Bar Logic (Crash-Proof)
    if (searchBar) {
        searchBar.addEventListener('input', function() {
            const keyword = this.value.toLowerCase();
            
            const searchedBooks = books.filter(book => {
                const bookTitle = book.title ? book.title.toLowerCase() : '';
                const bookAuthor = book.author ? book.author.toLowerCase() : '';
                
                return bookTitle.includes(keyword) || bookAuthor.includes(keyword);
            });
            renderBooks(searchedBooks);
            
            // Reset category buttons visual to 'All'
            filterButtons.forEach(btn => btn.classList.remove('active'));
            if(filterButtons.length > 0) filterButtons[0].classList.add('active');
        });
    }
}

// --- 4. MODAL & DATABASE AJAX LOGIC ---
let selectedBookId = null;

function openModal(book) {
    document.getElementById('checkoutModal').style.display = 'flex';
    document.getElementById('modalTitle').innerText = book.title;
    document.getElementById('modalAuthor').innerText = book.author;
    document.getElementById('modalCategory').innerText = book.category || 'Uncategorized';
    document.getElementById('modalImg').src = book.img;
    document.getElementById('modalDescription').innerText = book.description;
    
    // Save ID for PHP
    selectedBookId = book.id;

    // Auto calculate return date (Today + 14 days)
    const today = new Date();
    const returnDate = new Date();
    returnDate.setDate(today.getDate() + 14); 
    const options = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
    
    document.getElementById('tglPinjam').innerText = today.toLocaleDateString('en-US', options);
    document.getElementById('tglKembali').innerText = returnDate.toLocaleDateString('en-US', options);

    // Biar kursor langsung standby di input pertama
    setTimeout(() => {
        const firstInput = document.querySelector('.modal-body input');
        if(firstInput) firstInput.focus();
    }, 100);
}

function closeModal() {
    // 1. Sembunyiin Modal
    document.getElementById('checkoutModal').style.display = 'none';
    
    // 2. Reset ID Buku yang dipilih
    selectedBookId = null;

    // 3. CLEANING TIME: Kosongin semua barisan input
    const inputs = document.querySelectorAll('.modal-body input');
    inputs.forEach(input => {
        input.value = ''; // Paksa jadi kosong lagi
    });

    // 4. (Opsional) Balikin teks tombol ke semula kalau tadi keganti
    const btnSubmit = document.querySelector('.btn-submit');
    if(btnSubmit) {
        btnSubmit.innerText = "Confirm Borrowing";
        btnSubmit.disabled = false;
    }
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('checkoutModal');
    if (event.target == modal) {
        closeModal();
    }
}

// Final Action: Confirm Borrowing
// Final Action: Confirm Borrowing
const btnSubmit = document.querySelector('.btn-submit');
if (btnSubmit) {
    btnSubmit.addEventListener('click', function() {
        const inputs = document.querySelectorAll('.modal-body input');
        const nimValue = inputs[0].value.trim();
        const namaValue = inputs[1].value.trim();

        // 🚨 VALIDASI 1: Cek kalau ada yang kosong
        if (nimValue === "" || namaValue === "") {
            Swal.fire({ 
                title: 'Incomplete Data!', 
                text: 'Please enter your Student ID and Full Name first!', 
                imageUrl: 'IMG/Wrong.png', // Panggil Maskot Error
                imageWidth: 120, // Atur ukuran maskot biar nggak kegedean
                confirmButtonColor: '#4A5FA8' 
            });
            return; 
        }

        // 🚨 VALIDASI 2: Cek NIM harus EXACTLY 12 digit ANGKA (Pake Regex)
        const nimRegex = /^\d{12}$/;
        if (!nimRegex.test(nimValue)) {
            Swal.fire({ 
                title: 'Invalid Student ID!', 
                text: 'Student ID must be exactly 12 digits (numbers only). Example: 001202500123', 
                imageUrl: 'IMG/Wrong.png', // Panggil Maskot Error
                imageWidth: 120,
                confirmButtonColor: '#4A5FA8' 
            });
            return; 
        }

        // Package data for backend
        const formData = new FormData();
        formData.append('book_id', selectedBookId);
        formData.append('student_id', nimValue);
        formData.append('full_name', namaValue);

        // Prevent double-clicking
        btnSubmit.innerText = "Processing...";
        btnSubmit.disabled = true;

        // Send data to PHP via Fetch API
        fetch('proses_pinjam.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                Swal.fire({ 
                    title: 'Checkout Successful!', 
                    html: `Enjoy reading!<br><br><span style="font-size:0.9rem; color:#64748b;">${data.message}</span>`, 
                    imageUrl: 'IMG/Right.png', // Panggil Maskot Sukses
                    imageWidth: 120,
                    confirmButtonColor: '#4A5FA8' 
                }).then(() => { 
                    window.location.reload(); 
                });
            } else {
                Swal.fire({ 
                    title: 'Oops!', 
                    text: data.message, 
                    imageUrl: 'IMG/Wrong.png', // Panggil Maskot Error
                    imageWidth: 120,
                    confirmButtonColor: '#4A5FA8' 
                });
            }
        })
        .catch(error => {
            Swal.fire({ 
                title: 'Server Error', 
                text: 'Failed to connect to the database. Check your XAMPP.', 
                imageUrl: 'IMG/Wrong.png', // Panggil Maskot Error
                imageWidth: 120,
                confirmButtonColor: '#4A5FA8' 
            });
            console.error(error);
        })
        .finally(() => {
            btnSubmit.innerText = "Confirm Borrowing";
            btnSubmit.disabled = false;
        });
    });
}