/**
 * File: script.js
 * Deskripsi: JavaScript untuk fitur interaktif aplikasi Reading Tracker
 * Fungsi: Validasi, animasi, dan interaksi UI
 */

// ===== INISIALISASI SAAT DOM LOADED =====
document.addEventListener('DOMContentLoaded', function() {
    initializeRatingInputs();
    initializeToastNotifications();
});

/**
 * Fungsi untuk menginisialisasi input rating dengan preview bintang
 * Mengubah tampilan bintang saat user mengubah nilai rating
 */
function initializeRatingInputs() {
    const ratingInputs = document.querySelectorAll('input[name="rating"]');
    
    ratingInputs.forEach(input => {
        // Event listener untuk perubahan nilai rating
        input.addEventListener('input', function() {
            updateRatingDisplay(this);
        });
        
        // Set initial display
        updateRatingDisplay(input);
    });
}

/**
 * Update tampilan bintang rating
 * @param {HTMLElement} input - Element input rating
 */
function updateRatingDisplay(input) {
    const rating = parseInt(input.value) || 0;
    const displayElement = input.parentElement.querySelector('.rating-display');
    
    if (displayElement) {
        let stars = '';
        for (let i = 1; i <= 5; i++) {
            stars += i <= rating ? '★' : '☆';
        }
        displayElement.textContent = stars;
    }
}

/**
 * Inisialisasi sistem notifikasi toast
 * Toast adalah notifikasi pop-up yang muncul di bawah layar
 */
function initializeToastNotifications() {
    // Check if toast element exists
    const toast = document.getElementById('toast');
    if (!toast) {
        console.warn('Toast element not found');
    }
}

/**
 * Fungsi untuk menampilkan toast notification
 * @param {string} message - Pesan yang akan ditampilkan
 * @param {string} type - Tipe notifikasi: 'success', 'error', 'warning', 'info'
 * @param {number} duration - Durasi tampilan notifikasi dalam milidetik
 */
function showToast(message, type = 'info', duration = 3000) {
    const toast = document.getElementById('toast');
    if (!toast) return;
    
    toast.textContent = message;
    toast.className = 'toast show ' + type;
    
    // Hapus class show setelah durasi berakhir
    setTimeout(() => {
        toast.classList.remove('show');
    }, duration);
}

/**
 * Fungsi validasi form tambah/edit buku
 * @param {HTMLElement} form - Element form yang akan divalidasi
 * @return {object} - Object berisi {isValid: boolean, errors: array}
 */
function validateBookForm(form) {
    const errors = [];
    
    // Validasi judul
    const judul = form.querySelector('input[name="judul"]').value.trim();
    if (!judul) {
        errors.push('Judul buku wajib diisi!');
    }
    
    // Validasi penulis
    const penulis = form.querySelector('input[name="penulis"]').value.trim();
    if (!penulis) {
        errors.push('Penulis wajib diisi!');
    }
    
    // Validasi genre
    const genre = form.querySelector('select[name="genre"]').value;
    if (!genre) {
        errors.push('Genre harus dipilih!');
    }
    
    // Validasi status
    const status = form.querySelector('select[name="status"]').value;
    if (!status) {
        errors.push('Status harus dipilih!');
    }
    
    // Validasi rating
    const rating = parseInt(form.querySelector('input[name="rating"]').value) || 0;
    if (rating < 0 || rating > 5) {
        errors.push('Rating harus antara 0-5!');
    }
    
    return {
        isValid: errors.length === 0,
        errors: errors
    };
}

/**
 * Fungsi untuk format tanggal ke format lokal Indonesia
 * @param {string} dateString - String tanggal dari database
 * @return {string} - Tanggal terformat
 */
function formatTanggalIndonesia(dateString) {
    const options = { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    
    return new Date(dateString).toLocaleDateString('id-ID', options);
}

/**
 * Fungsi untuk debouncing (menunda eksekusi fungsi)
 * Berguna untuk search real-time agar tidak terlalu banyak request
 * @param {function} func - Fungsi yang akan di-debounce
 * @param {number} wait - Waktu tunggu dalam milidetik
 * @return {function} - Fungsi yang sudah di-debounce
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Fungsi untuk membuat rating bintang visual di client-side
 * @param {number} rating - Nilai rating (0-5)
 * @return {string} - String berisi bintang
 */
function createStarRating(rating) {
    rating = parseInt(rating) || 0;
    let stars = '';
    for (let i = 1; i <= 5; i++) {
        stars += i <= rating ? '★' : '☆';
    }
    return stars;
}

/**
 * Fungsi untuk sanitasi HTML (mencegah XSS di client-side)
 * @param {string} text - Text yang akan disanitasi
 * @return {string} - Text yang sudah disanitasi
 */
function sanitizeHTML(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

/**
 * Fungsi untuk mengubah status badge color
 * @param {string} status - Status buku
 * @return {string} - Nama class untuk styling
 */
function getStatusBadgeClass(status) {
    switch(status) {
        case 'Belum Dibaca':
            return 'badge-secondary';
        case 'Sedang Dibaca':
            return 'badge-warning';
        case 'Selesai':
            return 'badge-success';
        default:
            return 'badge-dark';
    }
}

/**
 * Fungsi untuk animasi fade-in pada element
 * @param {HTMLElement} element - Element yang akan di-animate
 * @param {number} duration - Durasi animasi dalam milidetik
 */
function fadeIn(element, duration = 500) {
    element.style.opacity = '0';
    element.style.transition = `opacity ${duration}ms ease-in`;
    
    setTimeout(() => {
        element.style.opacity = '1';
    }, 10);
}

/**
 * Fungsi untuk animasi fade-out pada element
 * @param {HTMLElement} element - Element yang akan di-animate
 * @param {number} duration - Durasi animasi dalam milidetik
 */
function fadeOut(element, duration = 500) {
    element.style.opacity = '1';
    element.style.transition = `opacity ${duration}ms ease-out`;
    
    setTimeout(() => {
        element.style.opacity = '0';
    }, 10);
}

/**
 * Fungsi untuk scroll smooth ke element tertentu
 * @param {HTMLElement} element - Element yang dituju
 * @param {number} offset - Offset dari top dalam pixel
 */
function scrollToElement(element, offset = 0) {
    const topPos = element.offsetTop - offset;
    
    window.scrollTo({
        top: topPos,
        behavior: 'smooth'
    });
}

/**
 * Fungsi untuk toggle visibility element
 * @param {HTMLElement} element - Element yang akan di-toggle
 */
function toggleVisibility(element) {
    if (element.style.display === 'none') {
        element.style.display = 'block';
        fadeIn(element, 300);
    } else {
        element.style.display = 'none';
    }
}

/**
 * Fungsi untuk check koneksi internet
 * @return {Promise<boolean>} - True jika online, false jika offline
 */
async function checkInternetConnection() {
    try {
        const response = await fetch('//cdn.jsdelivr.net/npm/bootstrap@latest/dist/css/bootstrap.min.css', {
            method: 'HEAD',
            mode: 'no-cors'
        });
        return true;
    } catch (error) {
        return false;
    }
}

/**
 * Fungsi untuk localStorage - menyimpan preferensi user
 * @param {string} key - Kunci data
 * @param {*} value - Nilai yang akan disimpan
 */
function saveToLocalStorage(key, value) {
    try {
        localStorage.setItem(key, JSON.stringify(value));
    } catch (e) {
        console.error('LocalStorage error:', e);
    }
}

/**
 * Fungsi untuk mengambil data dari localStorage
 * @param {string} key - Kunci data
 * @return {*} - Nilai yang tersimpan atau null
 */
function getFromLocalStorage(key) {
    try {
        const item = localStorage.getItem(key);
        return item ? JSON.parse(item) : null;
    } catch (e) {
        console.error('LocalStorage error:', e);
        return null;
    }
}

/**
 * Fungsi untuk format angka dengan pemisah ribuan
 * @param {number} num - Angka yang akan diformat
 * @return {string} - Angka terformat
 */
function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}

/**
 * Fungsi untuk generate ID unik (untuk keperluan tertentu)
 * @return {string} - ID unik
 */
function generateUniqueID() {
    return 'id_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
}

/**
 * Export fungsi-fungsi penting untuk debugging atau testing
 * Uncomment jika diperlukan
 */
// window.BookTrackerUtils = {
//     sanitizeHTML,
//     createStarRating,
//     getStatusBadgeClass,
//     debounce,
//     validateBookForm
// };

console.log('Reading Tracker - Script loaded successfully! 📚');
