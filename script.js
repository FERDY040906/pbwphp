// ========== GLOBAL ERROR HANDLER ==========
window.onerror = function(message, source, lineno, colno, error) {
    console.error('Global Error:', message, 'at', source, lineno, colno);
    // Show user-friendly error if notification system works, otherwise alert
    try {
        const notif = document.getElementById('notificationText');
        if (notif) {
            showNotification('System Error: ' + message + ' (Line ' + lineno + ')', 'error');
        } else {
            // Fallback for critical errors before DOM load
            // alert('System Error: ' + message); 
        }
    } catch(e) {}
};

// ========== IMPROVED SEARCH FUNCTIONALITY ==========
const searchToggle = document.getElementById('searchToggle');
const searchContainer = document.getElementById('searchContainer');

const searchInput = document.getElementById('searchInput');
const searchBtn = document.getElementById('searchBtn');
const searchResults = document.getElementById('searchResults');

// Data untuk pencarian dengan informasi lengkap
// Data awal kosong, akan diisi dari API
let searchData = [];
let detailPageData = {};

// Fetch data dari API saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    fetch('api/ambil_kamar.php')
        .then(response => response.json())
        .then(data => {
            searchData = data.searchData;
            detailPageData = data.detailPageData;
            console.log('Data kamar berhasil dimuat:', searchData.length, 'items');
            
            // Initialize pagination after data is loaded
            // DISABLED: Using PHP SSR for content rendering
            // window.initPagination('villa', '#villasContainer', '#villasPagination');
        })
        .catch(error => console.error('Error fetching data:', error));
});


// Toggle search bar
if (searchToggle) {
    searchToggle.addEventListener('click', function(e) {
        e.stopPropagation();
        searchContainer.classList.toggle('active');
        searchToggle.classList.toggle('active');
        
        if (searchContainer.classList.contains('active')) {
            searchInput.focus();
        } else {
            searchResults.classList.remove('active');
            searchInput.value = '';
        }
    });
}

// Search functionality
if (searchBtn) {
    searchBtn.addEventListener('click', performSearch);
}

if (searchInput) {
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            performSearch();
        }
    });

    // Real-time search
    searchInput.addEventListener('input', function() {
        if (this.value.trim().length > 0) {
            performSearch();
        } else {
            searchResults.classList.remove('active');
        }
    });
}


function performSearch() {
    const searchTerm = searchInput.value.toLowerCase().trim();
    
    if (!searchTerm) {
        searchResults.classList.remove('active');
        return;
    }
    
    // Filter data
    const filteredResults = searchData.filter(item => {
        return (
            item.name.toLowerCase().includes(searchTerm) ||
            item.type.toLowerCase().includes(searchTerm) ||
            item.description.toLowerCase().includes(searchTerm) ||
            item.features.some(feature => feature.toLowerCase().includes(searchTerm))
        );
    });
    
    // Display results
    displaySearchResults(filteredResults);
    
    // Show notification
    if (filteredResults.length > 0) {
        showNotification(`Ditemukan ${filteredResults.length} hasil untuk "${searchTerm}"`);
    } else {
        showNotification(`Tidak ditemukan hasil untuk "${searchTerm}"`);
    }
}

function displaySearchResults(results) {
    if (results.length === 0) {
        searchResults.innerHTML = `
            <div class="no-results">
                <i class="fas fa-search"></i>
                <h4>Tidak ditemukan hasil</h4>
                <p>Coba kata kunci lain seperti "suite", "villa", atau "family"</p>
            </div>
        `;
    } else {
        let html = '';
        results.forEach(item => {
            const priceFormatted = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(item.price);
            
            html += `
                <div class="search-result-item" onclick="openDetailPage('${item.id}')">
                    <img src="${item.img}" alt="${item.name}" class="search-result-img">
                    <div class="search-result-info">
                        <h4>${item.name}</h4>
                        <p>${item.description.substring(0, 120)}...</p>
                        <div class="search-result-features">
                            ${item.features.slice(0, 3).map(feature => `
                                <div class="search-result-feature">
                                    <i class="fas fa-check-circle"></i>
                                    <span>${feature}</span>
                                </div>
                            `).join('')}
                        </div>
                        <span class="search-result-type">
                            ${item.type === 'hotel' ? 'Kamar Hotel' : 'Villa Mewah'}
                        </span>
                    </div>
                    <div class="search-result-price">
                        ${priceFormatted}
                        <span>/ malam</span>
                    </div>
                </div>
            `;
        });
        searchResults.innerHTML = html;
    }
    
    searchResults.classList.add('active');
}

// Close search when clicking outside
// Close search when clicking outside
document.addEventListener('click', function(event) {
    if (searchContainer && searchToggle && 
        !searchContainer.contains(event.target) && 
        !searchToggle.contains(event.target)) {
        searchContainer.classList.remove('active');
        searchToggle.classList.remove('active');
        searchResults.classList.remove('active');
    }
});

// ========== DETAIL PAGE LOGIC ==========
let currentRoomId = '';
let currentImageIndex = 0;
let roomImages = [];

function openDetailPage(roomId) {
    // AUTH CHECK: Warn user if not logged in when clicking "Lihat Detail & Pesan"
    if (!window.currentUser) {
        showNotification('Silakan login terlebih dahulu untuk melihat detail dan memesan kamar.', 'error');
        setTimeout(() => {
            window.location.href = 'login.php';
        }, 1500);
        return;
    }

    const room = searchData.find(r => r.id === roomId);
    if (!room) return;
    currentRoomId = roomId;
    const data = detailPageData[roomId] || detailPageData['single'];
    
    // Set data ke elemen detail page
    document.getElementById('detailPageTitle').textContent = data.name;
    document.getElementById('detailRoomName').textContent = data.name;
    document.getElementById('detailDescription').textContent = data.description;
    
    // Format price
    const priceFormatted = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(data.price);
    
    document.getElementById('detailPrice').textContent = `${priceFormatted} / malam`;
    document.getElementById('actionPrice').textContent = priceFormatted.split(',')[0];
    
    // Set rating stars
    const ratingElement = document.getElementById('detailRating');
    ratingElement.innerHTML = '';
    const fullStars = Math.floor(data.rating);
    const hasHalfStar = data.rating % 1 >= 0.5;
    
    for (let i = 0; i < fullStars; i++) {
        ratingElement.innerHTML += '<i class="fas fa-star"></i>';
    }
    if (hasHalfStar) {
        ratingElement.innerHTML += '<i class="fas fa-star-half-alt"></i>';
    }
    
    // Set highlights
    const highlightsElement = document.getElementById('detailHighlights');
    highlightsElement.innerHTML = data.features.map(feature => `
        <div class="highlight-item">
            <div class="highlight-icon">
                <i class="fas fa-${feature.icon}"></i>
            </div>
            <div>
                <h4>${feature.text}</h4>
            </div>
        </div>
    `).join('');
    
    // Set facilities
    const facilitiesElement = document.getElementById('detailFacilities');
    facilitiesElement.innerHTML = Object.entries(data.facilities).map(([category, items]) => `
        <div class="facility-category">
            <h4>${category}</h4>
            <ul class="facility-list">
                ${items.map(item => `
                    <li class="facility-item">
                        <i class="fas fa-check"></i>
                        <span>${item}</span>
                    </li>
                `).join('')}
            </ul>
        </div>
    `).join('');
    
    // Set gallery images
    roomImages = data.images;
    currentImageIndex = 0;
    updateGallery();
    
    // Show detail page
    document.getElementById('detailPage').classList.add('active');
    document.body.style.overflow = 'hidden';
    
    // Close search if open
    searchContainer.classList.remove('active');
    searchToggle.classList.remove('active');
    searchResults.classList.remove('active');
}

function updateGallery() {
    const mainImage = document.getElementById('mainImage');
    const thumbnailGallery = document.getElementById('thumbnailGallery');
    
    if (roomImages.length > 0) {
        mainImage.src = roomImages[currentImageIndex];
        mainImage.alt = `Room Image ${currentImageIndex + 1}`;
        
        thumbnailGallery.innerHTML = roomImages.map((img, index) => `
            <div class="thumbnail-item ${index === currentImageIndex ? 'active' : ''}" 
                 onclick="setActiveImage(${index})">
                <img src="${img}" alt="Thumbnail ${index + 1}">
            </div>
        `).join('');
    }
}

function setActiveImage(index) {
    currentImageIndex = index;
    updateGallery();
}

function changeImage(direction) {
    currentImageIndex += direction;
    if (currentImageIndex < 0) {
        currentImageIndex = roomImages.length - 1;
    } else if (currentImageIndex >= roomImages.length) {
        currentImageIndex = 0;
    }
    updateGallery();
}

function closeDetailPage() {
    document.getElementById('detailPage').classList.remove('active');
    document.body.style.overflow = 'auto';
}

function bookFromDetailPage() {
    const roomName = document.getElementById('detailRoomName').textContent;
    showNotification(`Memproses pemesanan untuk ${roomName}`);
    
    // Scroll to booking form
    setTimeout(() => {
        closeDetailPage();
        document.getElementById('booking-contact').scrollIntoView({ behavior: 'smooth' });
        
        // Set room type in booking form
        const roomTypeSelect = document.getElementById('room-type');
        roomTypeSelect.value = currentRoomId;
    }, 1000);
}

// ========== FACILITIES MODAL FUNCTIONS ==========
const facilitiesData = {
    'hotel': {
        title: 'Fasilitas Hotel FERDYLUXE',
        categories: [
            {
                title: 'Layanan Kamar',
                facilities: [
                    { icon: 'concierge-bell', name: '24-Hour Room Service', desc: 'Layanan kamar 24 jam dengan menu lengkap' },
                    { icon: 'spa', name: 'Turndown Service', desc: 'Layanan persiapan kamar untuk malam hari' },
                    { icon: 'broom', name: 'Housekeeping', desc: 'Pembersihan kamar harian' },
                    { icon: 'tshirt', name: 'Laundry & Dry Cleaning', desc: 'Layanan laundry ekspres' }
                ]
            },
            {
                title: 'Fasilitas Umum',
                facilities: [
                    { icon: 'wifi', name: 'High-Speed WiFi', desc: 'WiFi gratis di seluruh area hotel' },
                    { icon: 'parking', name: 'Valet Parking', desc: 'Parkir valet dengan keamanan 24 jam' },
                    { icon: 'bell', name: 'Concierge Service', desc: 'Layanan konsierge untuk kebutuhan tamu' },
                    { icon: 'business-time', name: 'Business Center', desc: 'Fasilitas bisnis lengkap' }
                ]
            }
        ]
    },
    'villa': {
        title: 'Fasilitas Villa FERDYLUXE',
        categories: [
            {
                title: 'Fasilitas Pribadi',
                facilities: [
                    { icon: 'swimming-pool', name: 'Private Pool', desc: 'Kolam renang pribadi di setiap villa' },
                    { icon: 'tree', name: 'Private Garden', desc: 'Taman pribadi yang luas' },
                    { icon: 'utensils', name: 'Fully Equipped Kitchen', desc: 'Dapur lengkap dengan peralatan' },
                    { icon: 'car', name: 'Private Garage', desc: 'Garasi pribadi untuk 2 mobil' }
                ]
            },
            {
                title: 'Layanan Villa',
                facilities: [
                    { icon: 'user-tie', name: 'Private Butler', desc: 'Butler pribadi 24 jam' },
                    { icon: 'chef', name: 'Private Chef', desc: 'Koki pribadi (opsional)' },
                    { icon: 'spa', name: 'In-Villa Spa', desc: 'Perawatan spa di dalam villa' },
                    { icon: 'shuttle-van', name: 'Private Transport', desc: 'Transportasi pribadi' }
                ]
            }
        ]
    },
    'wellness': {
        title: 'Fasilitas Wellness & Spa',
        categories: [
            {
                title: 'Spa Treatment',
                facilities: [
                    { icon: 'spa', name: 'Traditional Massage', desc: 'Pijat tradisional Indonesia' },
                    { icon: 'hands', name: 'Aromatherapy', desc: 'Terapi aroma untuk relaksasi' },
                    { icon: 'leaf', name: 'Herbal Treatment', desc: 'Perawatan dengan bahan herbal alami' },
                    { icon: 'water', name: 'Hydrotherapy', desc: 'Terapi air untuk kesehatan' }
                ]
            },
            {
                title: 'Wellness Facilities',
                facilities: [
                    { icon: 'hot-tub', name: 'Jacuzzi', desc: 'Jacuzzi dengan air hangat' },
                    { icon: 'wind', name: 'Sauna & Steam Room', desc: 'Sauna tradisional dan ruang uap' },
                    { icon: 'snowflake', name: 'Ice Room', desc: 'Ruang es untuk terapi dingin' },
                    { icon: 'restroom', name: 'Changing Rooms', desc: 'Ruang ganti dengan locker' }
                ]
            }
        ]
    },
    'recreation': {
        title: 'Fasilitas Rekreasi',
        categories: [
            {
                title: 'Sports Facilities',
                facilities: [
                    { icon: 'dumbbell', name: 'Fitness Center', desc: 'Gym dengan peralatan modern' },
                    { icon: 'swimmer', name: 'Main Swimming Pool', desc: 'Kolam renang utama Olympic size' },
                    { icon: 'table-tennis', name: 'Sports Court', desc: 'Lapangan tenis dan badminton' },
                    { icon: 'bicycle', name: 'Bicycle Rental', desc: 'Penyewaan sepeda untuk eksplorasi' }
                ]
            }
        ]
    },
    'restaurant': {
        title: 'Fasilitas Restoran & Dining',
        categories: [
            {
                title: 'Dining Options',
                facilities: [
                    { icon: 'utensils', name: 'Fine Dining Restaurant', desc: 'Restoran fine dining dengan chef ternama' },
                    { icon: 'cocktail', name: 'Pool Bar & Lounge', desc: 'Bar tepi kolam dengan cocktail spesial' },
                    { icon: 'coffee', name: 'Lobby Lounge', desc: 'Lounge dengan live music' },
                    { icon: 'fire', name: 'BBQ Night', desc: 'Barbecue malam di tepi pantai' }
                ]
            }
        ]
    }
};

function openFacilities(type) {
    const data = facilitiesData[type] || facilitiesData['hotel'];
    
    document.getElementById('facilitiesTitle').textContent = data.title;
    
    let contentHTML = '';
    data.categories.forEach(category => {
        contentHTML += `
            <div class="facilities-category">
                <h3>${category.title}</h3>
                <div class="facilities-grid-modal">
                    ${category.facilities.map(facility => `
                        <div class="facility-item-modal">
                            <div class="facility-icon-modal">
                                <i class="fas fa-${facility.icon}"></i>
                            </div>
                            <h4>${facility.name}</h4>
                            <p>${facility.desc}</p>
                        </div>
                    `).join('')}
                </div>
            </div>
        `;
    });
    
    document.getElementById('facilitiesContent').innerHTML = contentHTML;
    document.getElementById('facilitiesModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeFacilities() {
    document.getElementById('facilitiesModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// ========== GALLERY FILTER FUNCTIONALITY ==========
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            
            // Filter gallery items
            galleryItems.forEach(item => {
                const category = item.getAttribute('data-category');
                
                if (filter === 'all' || filter === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});


// ========== AUTO-FILL FORM IF LOGGED IN ==========
document.addEventListener('DOMContentLoaded', function() {
    if (window.currentUser) {
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const phoneInput = document.getElementById('phone');
        
        if (nameInput) nameInput.value = window.currentUser.name;
        if (emailInput) emailInput.value = window.currentUser.email;
        if (phoneInput) phoneInput.value = window.currentUser.phone;
    }
});

// ========== BOOKING FORM FUNCTIONALITY ==========
const bookingForm = document.getElementById('bookingForm');
if (bookingForm) {
    bookingForm.addEventListener('submit', function(e) {
        e.preventDefault();

        // Check if user is logged in
        if (!window.currentUser) {
        showNotification('Silakan login terlebih dahulu untuk melakukan pemesanan.', 'error');
        setTimeout(() => {
            window.location.href = 'login.php';
        }, 1500);
        return;
    }
    
    // Get form data
    const formData = {
        checkIn: document.getElementById('check-in').value,
        checkOut: document.getElementById('check-out').value,
        guests: document.getElementById('guests').value,
        roomType: document.getElementById('room-type').value,
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        message: document.getElementById('message').value
    };
    
    // Basic validation
    console.log('Validating form data:', formData);

    if (!formData.checkIn || !formData.checkOut) {
        console.warn('Validation failed: Missing dates');
        showNotification('Mohon isi tanggal check-in dan check-out');
        return;
    }
    
    if (!formData.guests || formData.guests < 1) {
        console.warn('Validation failed: Invalid guests');
        showNotification('Mohon isi jumlah tamu dengan benar');
        return;
    }
    
    if (!formData.roomType) {
        console.warn('Validation failed: Missing room type');
        showNotification('Mohon pilih tipe kamar/villa');
        return;
    }
    
    if (!formData.name || !formData.email || !formData.phone) {
        console.warn('Validation failed: Missing contact info');
        showNotification('Mohon lengkapi data pribadi Anda');
        return;
    }
    
    // Show loading
    showNotification('Memproses data pemesanan...');
    
    // Find room details
    const selectedRoom = searchData.find(r => r.id === formData.roomType) || 
                        Object.values(detailPageData || {}).find(r => r.id === formData.roomType) ||
                        { name: 'Kamar Dipilih', price: 0, img: '' };
                        
    // Prepare booking data object
    const bookingData = {
        userId: window.currentUser ? window.currentUser.id : null, 
        checkInDate: formData.checkIn,
        checkOutDate: formData.checkOut,
        guestCount: formData.guests,
        roomType: formData.roomType,
        roomName: selectedRoom.name,
        roomPrice: selectedRoom.price,
        roomImage: selectedRoom.img || (selectedRoom.images ? selectedRoom.images[0] : ''),
        customerName: formData.name,
        customerEmail: formData.email,
        customerPhone: formData.phone,
        specialRequest: formData.message
    };
    
    // Save to localStorage
    localStorage.setItem('ferdyluxe_booking', JSON.stringify(bookingData));
    
    // Redirect to payment page
    setTimeout(() => {
        window.location.href = 'payment.php';
    }, 1000);
});
}

// ========== INQUIRY MODAL FUNCTIONS ==========
function showInquiryModal() {
    document.getElementById('inquiryModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeInquiryModal() {
    document.getElementById('inquiryModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// ========== NOTIFICATION FUNCTION ==========
function showNotification(message) {
    // Remove existing notification
    const existingNotification = document.querySelector('.booking-notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    // Create new notification
    const notification = document.createElement('div');
    notification.className = 'booking-notification';
    notification.innerHTML = `
        <i class="fas fa-check-circle"></i> ${message}
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease forwards';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 300);
    }, 5000);
}

// ========== SMOOTH SCROLL FOR NAVIGATION ==========
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
            // Close search if open
            searchContainer.classList.remove('active');
            searchToggle.classList.remove('active');
            searchResults.classList.remove('active');
            
            // Scroll to target
            targetElement.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

// ========== SET MIN DATE FOR BOOKING FORM ==========
// ========== SET MIN DATE FOR BOOKING FORM ==========
const checkInInput = document.getElementById('check-in');
const checkOutInput = document.getElementById('check-out');

if (checkInInput && checkOutInput) {
    const today = new Date().toISOString().split('T')[0];
    checkInInput.min = today;
    checkOutInput.min = today;

    checkInInput.addEventListener('change', function() {
        checkOutInput.min = this.value;
    });
}

// =========================================
//          CONFIRMATION PAGE SCRIPTS        
// =========================================

        // ========== DATA KONFIRMASI ==========
        const confirmationData = {
            bookingId: "",
            bookingDate: "",
            paymentMethod: "",
            paymentStatus: "",
            subtotal: 0,
            tax: 0,
            adminFee: 0,
            totalAmount: 0,
            
            propertyName: "",
            propertyImage: "",
            propertyAddress: "Jl. Panorama Indah No. 123, Semarang, Jawa Tengah",
            bedroomCount: "",
            bathroomCount: "",
            
            checkInDate: "",
            checkOutDate: "",
            duration: "",
            guestCount: "",
            
            customerName: "",
            customerEmail: "",
            customerPhone: "",
            specialRequest: ""
        };

        // Fungsi untuk memformat angka ke Rupiah
        function formatRupiah(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(amount);
        }

        // Fungsi untuk memformat tanggal
        function formatDate(dateString) {
            try {
                const date = new Date(dateString);
                if (isNaN(date.getTime())) {
                    return "Tanggal tidak valid";
                }
                const options = { 
                    weekday: 'long',
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                };
                return date.toLocaleDateString('id-ID', options);
            } catch (error) {
                console.error('Error formatting date:', error);
                return dateString || "Tanggal tidak tersedia";
            }
        }

        // Fungsi untuk format tanggal sederhana
        function formatSimpleDate(dateString) {
            try {
                const date = new Date(dateString);
                if (isNaN(date.getTime())) {
                    return "N/A";
                }
                const options = { 
                    day: 'numeric',
                    month: 'short', 
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                };
                return date.toLocaleDateString('id-ID', options);
            } catch (error) {
                return "N/A";
            }
        }

        // Old calculateNights removed to prevent conflict
        // Use calculateNightCount() defined below instead.


        // ========== LOAD DATA DARI LOCALSTORAGE ATAU API ==========
        function loadConfirmationData() {
            // Coba ambil ID dari URL
            const urlParams = new URLSearchParams(window.location.search);
            const bookingIdUrl = urlParams.get('bookingId');

            // Coba load dari payment data (primary localStorage)
            const paymentData = localStorage.getItem('ferdyluxe_payment');
            const bookingData = localStorage.getItem('ferdyluxe_booking');
            
            if (paymentData) {
                console.log("Loading from localStorage (payment)");
                try {
                    const payment = JSON.parse(paymentData);
                    
                    // Isi data dari payment
                    confirmationData.bookingId = payment.bookingId || bookingIdUrl || "FDLX-" + Math.floor(100000 + Math.random() * 900000);
                    confirmationData.bookingDate = payment.paymentDate || new Date().toISOString();
                    confirmationData.paymentMethod = payment.paymentMethod || "Transfer Bank";
                    confirmationData.paymentStatus = "Lunas";
                    
                    // Hitung harga
                    const nightCountVal = calculateNightCount(payment.checkInDate, payment.checkOutDate); 
                    const nightsVal = `${nightCountVal} Malam`;
                    const nightCount = nightCountVal;
                    const roomPrice = payment.roomPrice || 0;
                    const subtotal = roomPrice * nightCount;
                    const tax = (subtotal * 0.1);
                    const adminFee = 50000;
                    const total = subtotal + tax + adminFee;
                    
                    confirmationData.subtotal = subtotal;
                    confirmationData.tax = tax;
                    confirmationData.adminFee = adminFee;
                    confirmationData.totalAmount = total;
                    
                    // Data properti
                    confirmationData.propertyName = payment.roomName || "Villa Standard";
                    confirmationData.propertyImage = payment.roomImage || "https://images.unsplash.com/photo-1613977257363-707ba9348227";
                    
                    // Data tanggal
                    confirmationData.checkInDate = payment.checkInDate || new Date().toISOString();
                    confirmationData.checkOutDate = payment.checkOutDate || new Date().toISOString();
                    confirmationData.duration = nightsVal;
                    confirmationData.guestCount = payment.guestCount ? `${payment.guestCount} Orang` : "2 Orang";
                    
                    // Data pelanggan
                    confirmationData.customerName = payment.customerName || "Guest";
                    confirmationData.customerEmail = payment.customerEmail || "guest@example.com";
                    confirmationData.customerPhone = payment.customerPhone || "-";
                    confirmationData.specialRequest = payment.specialRequest || "Tidak ada permintaan khusus";
                    
                    // Tentukan kamar
                    updateRoomDetailsBasedOnName(confirmationData.propertyName);
                    
                    // Update tampilan
                    updateConfirmationDisplay();
                    
                } catch (error) {
                    console.error('Error parsing payment data:', error);
                    generateSampleData();
                    updateConfirmationDisplay();
                }
            } 
            // Jika tidak ada di payment, coba booking data (secondary localStorage)
            else if (bookingData) {
                console.log("Loading from localStorage (booking)");
                try {
                    const booking = JSON.parse(bookingData);
                    generateConfirmationFromBooking(booking);
                    updateConfirmationDisplay();
                } catch (error) {
                    console.error('Error parsing booking data:', error);
                    generateSampleData();
                    updateConfirmationDisplay();
                }
            } 
            // Jika tidak ada di localStorage, coba fetch dari API
            else if (bookingIdUrl) {
                console.log("Fetching from API for ID:", bookingIdUrl);
                fetch(`api/ambil_pesanan.php?id=${bookingIdUrl}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            confirmationData.bookingId = data.bookingId;
                            confirmationData.bookingDate = data.created_at;
                            confirmationData.paymentMethod = "Transfer Bank"; // Default/Unknown from basic DB schema
                            confirmationData.paymentStatus = data.status === 'dikonfirmasi' ? 'Lunas' : 'Menunggu Konfirmasi';
                            
                            confirmationData.totalAmount = parseFloat(data.total_harga);
                            // Reverse calculate for display (approximate)
                            confirmationData.adminFee = 50000;
                            const subtotalPlusTax = confirmationData.totalAmount - confirmationData.adminFee;
                            confirmationData.subtotal = subtotalPlusTax / 1.1; // Assuming 10% tax
                            confirmationData.tax = confirmationData.subtotal * 0.1;
                            
                            confirmationData.propertyName = data.roomName;
                            confirmationData.propertyImage = data.roomImage;
                            
                            confirmationData.checkInDate = data.checkInDate;
                            confirmationData.checkOutDate = data.checkOutDate;
                            
                            const oneDay = 24 * 60 * 60 * 1000;
                            const firstDate = new Date(data.checkInDate);
                            const secondDate = new Date(data.checkOutDate);
                            const diffDays = Math.round(Math.abs((firstDate - secondDate) / oneDay));
                            confirmationData.duration = `${diffDays} Malam`;
                            confirmationData.guestCount = data.guestCount ? `${data.guestCount} Orang` : "2 Orang"; // Default if not in DB
                            
                             confirmationData.customerName = data.customerName;
                            confirmationData.customerEmail = data.customerEmail;
                            confirmationData.customerPhone = data.customerPhone;
                            confirmationData.specialRequest = "-"; // Not in DB currently
                            
                            updateRoomDetailsBasedOnName(data.roomName);
                            updateConfirmationDisplay();
                        } else {
                            console.warn("API returned error:", data.message);
                            generateSampleData();
                            updateConfirmationDisplay();
                        }
                    })
                    .catch(err => {
                        console.error("API Fetch Error:", err);
                        generateSampleData();
                        updateConfirmationDisplay();
                    });
            }
            else {
                // Jika tidak ada data sama sekali, generate sample data
                console.log("No data found, generating sample");
                generateSampleData();
                updateConfirmationDisplay();
            }
        }
        
        function updateRoomDetailsBasedOnName(roomName) {
            const roomType = roomName?.toLowerCase() || "";
            if (roomType.includes('tropis') || roomType.includes('bali') || roomType.includes('modern') || roomType.includes('pegunungan')) {
                confirmationData.bedroomCount = "3 Kamar Tidur";
                confirmationData.bathroomCount = "3 Kamar Mandi";
            } else if (roomType.includes('ocean') || roomType.includes('luxury')) {
                confirmationData.bedroomCount = "5 Kamar Tidur";
                confirmationData.bathroomCount = "5 Kamar Mandi";
            } else if (roomType.includes('single') || roomType.includes('deluxe') || roomType.includes('suite') || roomType.includes('executive') || roomType.includes('presidential')) {
                confirmationData.bedroomCount = "1 Kamar Tidur";
                confirmationData.bathroomCount = "1 Kamar Mandi";
            } else {
                confirmationData.bedroomCount = "2 Kamar Tidur";
                confirmationData.bathroomCount = "2 Kamar Mandi";
            }
        }

        // ========== GENERATE SAMPLE DATA ==========
        function generateSampleData() {
            const now = new Date();
            const checkIn = new Date(now.getTime() + 86400000); // Tomorrow
            const checkOut = new Date(now.getTime() + 345600000); // 4 days from now
            
            confirmationData.bookingId = "FDLX-2024-" + Math.floor(100000 + Math.random() * 900000);
            confirmationData.bookingDate = now.toISOString();
            confirmationData.paymentMethod = "Transfer Bank BCA";
            confirmationData.paymentStatus = "Lunas";
            
            const roomPrice = 5000000;
            const nights = 3;
            const subtotal = roomPrice * nights;
            const tax = subtotal * 0.1;
            const adminFee = 50000;
            
            confirmationData.subtotal = subtotal;
            confirmationData.tax = tax;
            confirmationData.adminFee = adminFee;
            confirmationData.totalAmount = subtotal + tax + adminFee;
            
            confirmationData.propertyName = "Villa Tropis";
            confirmationData.propertyImage = "https://images.unsplash.com/photo-1613977257363-707ba9348227?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80";
            confirmationData.bedroomCount = "3 Kamar Tidur";
            confirmationData.bathroomCount = "3 Kamar Mandi";
            
            confirmationData.checkInDate = checkIn.toISOString();
            confirmationData.checkOutDate = checkOut.toISOString();
            confirmationData.duration = "3 Malam";
            confirmationData.guestCount = "4 Orang";
            
            confirmationData.customerName = "Budi Santoso";
            confirmationData.customerEmail = "budi.santoso@example.com";
            confirmationData.customerPhone = "+62 812 3456 7890";
            confirmationData.specialRequest = "Tempat tidur tambahan untuk anak";
        }

        // ========== GENERATE FROM BOOKING DATA ==========
        function generateConfirmationFromBooking(booking) {
            const now = new Date();
            const checkIn = new Date(booking.checkInDate || now.getTime() + 86400000);
            const checkOut = new Date(booking.checkOutDate || now.getTime() + 345600000);
            const nights = calculateNights(checkIn, checkOut);
            const nightCount = parseInt(nights) || 1;
            const roomPrice = booking.roomPrice || 5000000;
            const subtotal = roomPrice * nightCount;
            const tax = subtotal * 0.1;
            const adminFee = 50000;
            
            confirmationData.bookingId = booking.bookingId || "FDLX-2024-" + Math.floor(100000 + Math.random() * 900000);
            confirmationData.bookingDate = now.toISOString();
            confirmationData.paymentMethod = "Transfer Bank";
            confirmationData.paymentStatus = "Menunggu Konfirmasi";
            
            confirmationData.subtotal = subtotal;
            confirmationData.tax = tax;
            confirmationData.adminFee = adminFee;
            confirmationData.totalAmount = subtotal + tax + adminFee;
            
            confirmationData.propertyName = booking.roomName || "Villa Standard";
            confirmationData.propertyImage = booking.roomImage || "https://images.unsplash.com/photo-1613977257363-707ba9348227";
            
            // Tentukan jumlah kamar berdasarkan tipe
            const roomType = booking.roomName?.toLowerCase() || "";
            if (roomType.includes('tropis') || roomType.includes('bali') || roomType.includes('modern') || roomType.includes('pegunungan')) {
                confirmationData.bedroomCount = "3 Kamar Tidur";
                confirmationData.bathroomCount = "3 Kamar Mandi";
            } else if (roomType.includes('ocean') || roomType.includes('luxury')) {
                confirmationData.bedroomCount = "5 Kamar Tidur";
                confirmationData.bathroomCount = "5 Kamar Mandi";
            } else if (roomType.includes('single') || roomType.includes('deluxe') || roomType.includes('suite') || roomType.includes('executive') || roomType.includes('presidential')) {
                confirmationData.bedroomCount = "1 Kamar Tidur";
                confirmationData.bathroomCount = "1 Kamar Mandi";
            } else {
                confirmationData.bedroomCount = "2 Kamar Tidur";
                confirmationData.bathroomCount = "2 Kamar Mandi";
            }
            
            confirmationData.checkInDate = checkIn.toISOString();
            confirmationData.checkOutDate = checkOut.toISOString();
            confirmationData.duration = `${nightCount} Malam`;
            confirmationData.guestCount = booking.guestCount ? `${booking.guestCount} Orang` : "2 Orang";
            
            confirmationData.customerName = booking.customerName || "Guest";
            confirmationData.customerEmail = booking.customerEmail || "guest@example.com";
            confirmationData.customerPhone = booking.customerPhone || "-";
            confirmationData.specialRequest = booking.specialRequest || "Tidak ada permintaan khusus";
        }

        // ========== UPDATE DISPLAY ==========
        function updateConfirmationDisplay() {
            // Isi data konfirmasi
            document.getElementById('bookingId').textContent = confirmationData.bookingId;
            document.getElementById('bookingDate').textContent = formatDate(confirmationData.bookingDate);
            document.getElementById('paymentMethod').textContent = confirmationData.paymentMethod;
            document.getElementById('paymentStatus').textContent = confirmationData.paymentStatus;
            document.getElementById('paymentStatus').style.color = confirmationData.paymentStatus === 'Lunas' ? '#2e7d32' : '#ff9800';
            
            document.getElementById('subtotal').textContent = formatRupiah(confirmationData.subtotal);
            document.getElementById('tax').textContent = formatRupiah(confirmationData.tax);
            document.getElementById('adminFee').textContent = formatRupiah(confirmationData.adminFee);
            document.getElementById('totalAmount').textContent = formatRupiah(confirmationData.totalAmount);
            
            // Update booking status
            document.getElementById('bookingStatus').textContent = 
                confirmationData.paymentStatus === 'Lunas' ? 'Dikonfirmasi' : 'Menunggu Konfirmasi';
            
            // Data properti
            document.getElementById('propertyName').textContent = confirmationData.propertyName;
            document.getElementById('propertyTitle').textContent = confirmationData.propertyName;
            document.getElementById('propertyAddress').textContent = confirmationData.propertyAddress;
            document.getElementById('bedroomCount').textContent = confirmationData.bedroomCount;
            document.getElementById('bathroomCount').textContent = confirmationData.bathroomCount;
            
            if (confirmationData.propertyImage) {
                document.getElementById('propertyImage').src = confirmationData.propertyImage;
                document.getElementById('propertyImage').alt = confirmationData.propertyName;
            }
            
            // Data tanggal
            document.getElementById('checkInDate').textContent = formatSimpleDate(confirmationData.checkInDate);
            document.getElementById('checkOutDate').textContent = formatSimpleDate(confirmationData.checkOutDate);
            document.getElementById('duration').textContent = confirmationData.duration;
            document.getElementById('guestCount').textContent = confirmationData.guestCount;
            
            // Data pelanggan
            document.getElementById('customerName').textContent = confirmationData.customerName;
            document.getElementById('customerEmail').textContent = confirmationData.customerEmail;
            document.getElementById('customerPhone').textContent = confirmationData.customerPhone;
            document.getElementById('specialRequest').textContent = confirmationData.specialRequest;
            
            // ========== POPULATE PRINT INVOICE ==========
            document.getElementById('inv-id').textContent = confirmationData.bookingId;
            document.getElementById('inv-date').textContent = formatSimpleDate(confirmationData.bookingDate);
            document.getElementById('inv-status').textContent = confirmationData.paymentStatus.toUpperCase();
            
            document.getElementById('inv-customer-name').textContent = confirmationData.customerName;
            document.getElementById('inv-customer-email').textContent = confirmationData.customerEmail;
            document.getElementById('inv-customer-phone').textContent = confirmationData.customerPhone;
            
            document.getElementById('inv-property').textContent = confirmationData.propertyName;
            document.getElementById('inv-checkin').textContent = formatSimpleDate(confirmationData.checkInDate);
            document.getElementById('inv-checkout').textContent = formatSimpleDate(confirmationData.checkOutDate);
            document.getElementById('inv-duration').textContent = confirmationData.duration;
            document.getElementById('inv-guests').textContent = confirmationData.guestCount;
            
            // Invoice calculation
            document.getElementById('inv-night-count').textContent = parseInt(confirmationData.duration) || 1;
            document.getElementById('inv-subtotal').textContent = formatRupiah(confirmationData.subtotal);
            document.getElementById('inv-tax').textContent = formatRupiah(confirmationData.tax);
            document.getElementById('inv-admin').textContent = formatRupiah(confirmationData.adminFee);
            document.getElementById('inv-total').textContent = formatRupiah(confirmationData.totalAmount);
            
            // Setup countdown timer
            setupCountdownTimer();
            
            // Setup share functionality
            setupShareFunctionality();
        }

        // ========== COUNTDOWN TIMER ==========
        function setupCountdownTimer() {
            const checkInDate = new Date(confirmationData.checkInDate);
            
            function updateCountdown() {
                const now = new Date();
                const timeRemaining = checkInDate - now;
                
                if (timeRemaining <= 0) {
                    document.getElementById('days').textContent = '00';
                    document.getElementById('hours').textContent = '00';
                    document.getElementById('minutes').textContent = '00';
                    document.getElementById('seconds').textContent = '00';
                    
                    // Update status jika sudah waktunya check-in
                    if (timeRemaining < -86400000) { // More than 1 day past
                        document.getElementById('bookingStatus').textContent = 'Selesai';
                        document.querySelector('.booking-status').style.background = '#f5f5f5';
                        document.querySelector('.booking-status').style.color = '#666';
                    }
                    return;
                }
                
                const days = Math.floor(timeRemaining / (1000 * 60 * 60 * 24));
                const hours = Math.floor((timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);
                
                document.getElementById('days').textContent = days.toString().padStart(2, '0');
                document.getElementById('hours').textContent = hours.toString().padStart(2, '0');
                document.getElementById('minutes').textContent = minutes.toString().padStart(2, '0');
                document.getElementById('seconds').textContent = seconds.toString().padStart(2, '0');
            }
            
            // Update setiap detik
            updateCountdown();
            setInterval(updateCountdown, 1000);
        }

        // ========== SHARE FUNCTIONALITY ==========
        function setupShareFunctionality() {
            // WhatsApp share
            window.shareWhatsApp = function() {
                const message = `Halo! Saya baru saja memesan di FERDYLUXE.\n` +
                               `ID Pemesanan: ${confirmationData.bookingId}\n` +
                               `Properti: ${confirmationData.propertyName}\n` +
                               `Check-in: ${formatSimpleDate(confirmationData.checkInDate)}\n` +
                               `Check-out: ${formatSimpleDate(confirmationData.checkOutDate)}\n` +
                               `Total: ${formatRupiah(confirmationData.totalAmount)}\n\n` +
                               `Lihat detail: ${window.location.href}`;
                
                const url = `https://wa.me/?text=${encodeURIComponent(message)}`;
                window.open(url, '_blank');
                showNotification('Membuka WhatsApp...');
            };
            
            // Email share
            window.shareEmail = function() {
                const subject = `Konfirmasi Pemesanan ${confirmationData.bookingId} - FERDYLUXE`;
                const body = `Berikut detail pemesanan saya di FERDYLUXE:\n\n` +
                           `ID Pemesanan: ${confirmationData.bookingId}\n` +
                           `Properti: ${confirmationData.propertyName}\n` +
                           `Alamat: ${confirmationData.propertyAddress}\n` +
                           `Check-in: ${formatSimpleDate(confirmationData.checkInDate)}\n` +
                           `Check-out: ${formatSimpleDate(confirmationData.checkOutDate)}\n` +
                           `Durasi: ${confirmationData.duration}\n` +
                           `Jumlah Tamu: ${confirmationData.guestCount}\n` +
                           `Total Pembayaran: ${formatRupiah(confirmationData.totalAmount)}\n\n` +
                           `Informasi Pelanggan:\n` +
                           `Nama: ${confirmationData.customerName}\n` +
                           `Email: ${confirmationData.customerEmail}\n` +
                           `Telepon: ${confirmationData.customerPhone}\n\n` +
                           `Terima kasih!`;
                
                const url = `mailto:?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
                window.location.href = url;
            };
            
            // Copy to clipboard
            window.copyToClipboard = function() {
                const text = `ID Pemesanan: ${confirmationData.bookingId}\n` +
                           `Properti: ${confirmationData.propertyName}\n` +
                           `Check-in: ${formatSimpleDate(confirmationData.checkInDate)}\n` +
                           `Check-out: ${formatSimpleDate(confirmationData.checkOutDate)}\n` +
                           `Total: ${formatRupiah(confirmationData.totalAmount)}\n` +
                           `Link: ${window.location.href}`;
                
                navigator.clipboard.writeText(text)
                    .then(() => {
                        showNotification('Detail pemesanan berhasil disalin ke clipboard!');
                    })
                    .catch(err => {
                        console.error('Gagal menyalin: ', err);
                        // Fallback method
                        const textArea = document.createElement('textarea');
                        textArea.value = text;
                        document.body.appendChild(textArea);
                        textArea.select();
                        document.execCommand('copy');
                        document.body.removeChild(textArea);
                        showNotification('Detail pemesanan berhasil disalin!');
                    });
            };
        }

        // ========== DOWNLOAD FUNCTIONS ==========
        // ========== DOWNLOAD FUNCTIONS ==========
        window.downloadPDF = function() {
            showNotification('Membuka dialog cetak... Silakan pilih "Simpan sebagai PDF".');
            setTimeout(() => {
                window.print();
            }, 1000);
        };

        window.downloadVoucher = function() {
            showNotification('Membuka voucher... Silakan cetak atau simpan sebagai PDF.');
            setTimeout(() => {
                window.print();
            }, 1000);
        };

        window.downloadReceipt = function() {
            showNotification('Membuka bukti pembayaran... Silakan cetak atau simpan sebagai PDF.');
            setTimeout(() => {
                window.print();
            }, 1000);
        };

        // ========== PRINT FUNCTION ==========
        window.printConfirmation = function() {
            window.print();
        };

        // ========== NOTIFICATION FUNCTION ==========
        function showNotification(message) {
            const notification = document.getElementById('notification');
            const notificationText = document.getElementById('notificationText');
            
            notificationText.textContent = message;
            notification.style.display = 'block';
            
            // Auto hide after 5 seconds
            setTimeout(() => {
                notification.style.display = 'none';
            }, 5000);
        }

        // ========== INITIALIZE PAGE ==========
        // ========== INITIALIZE PAGE ==========
        document.addEventListener('DOMContentLoaded', function() {
            // Only run on confirmation page
            if (!document.querySelector('.confirmation-container')) return;

            // Check URL parameters
            const urlParams = new URLSearchParams(window.location.search);
            const bookingId = urlParams.get('bookingId');
            
            if (bookingId) {
                // Update booking ID if provided in URL
                confirmationData.bookingId = bookingId;
            }
            
            // Load confirmation data
            loadConfirmationData();
        });

// =========================================
//             PAYMENT PAGE SCRIPTS          
// =========================================

        // ========== DATA PEMESANAN DARI LOCALSTORAGE ==========
        const bookingData = {
            roomName: "",
            roomImage: "",
            roomPrice: 0,
            checkInDate: "",
            checkOutDate: "",
            guestCount: 0,
            nightCount: 0,
            taxPercentage: 10,
            adminFee: 50000,
            
            customerName: "",
            customerEmail: "",
            customerPhone: "",
            bookingId: "FDLX-" + new Date().getFullYear() + "-" + Math.floor(100000 + Math.random() * 900000)
        };

        // Fungsi untuk memformat angka ke Rupiah
        function formatRupiah(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(amount);
        }

        // Fungsi untuk menghitung total pembayaran
        function calculateTotal() {
            // Ensure nightCount is valid number
            const nights = parseInt(bookingData.nightCount) || 1;
            const subtotal = bookingData.roomPrice * nights;
            const taxAmount = (subtotal * bookingData.taxPercentage) / 100;
            const total = subtotal + taxAmount + bookingData.adminFee;
            
            return {
                subtotal: subtotal,
                taxAmount: taxAmount,
                total: total
            };
        }

        // Fungsi untuk menghitung jumlah malam (Returns Number)
        function calculateNightCount(checkIn, checkOut) {
            try {
                const oneDay = 24 * 60 * 60 * 1000;
                const firstDate = new Date(checkIn);
                const secondDate = new Date(checkOut);
                
                if (isNaN(firstDate.getTime()) || isNaN(secondDate.getTime())) {
                    return 1;
                }
                
                const diff = Math.round(Math.abs((firstDate - secondDate) / oneDay));
                return diff > 0 ? diff : 1;
            } catch (error) {
                return 1;
            }
        }

        // Format tanggal untuk display
        function formatDateForDisplay(dateString) {
            try {
                const date = new Date(dateString);
                if (isNaN(date.getTime())) return dateString;
                return date.toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric'
                });
            } catch (e) { return dateString; }
        }

        // ========== LOAD DATA DARI LOCALSTORAGE ==========
        function loadBookingData() {
            // Cek apakah ada data booking di localStorage
            const savedBooking = localStorage.getItem('ferdyluxe_booking');
            
            if (savedBooking) {
                try {
                    const booking = JSON.parse(savedBooking);
                    
                    // Update bookingData dengan data dari localStorage
                    Object.assign(bookingData, booking);
                    
                    // Hitung jumlah malam
                    if (bookingData.checkInDate && bookingData.checkOutDate) {
                        bookingData.nightCount = calculateNightCount(bookingData.checkInDate, bookingData.checkOutDate);
                    } else {
                        bookingData.nightCount = 1;
                    }

                    // Parse guestCount to number just in case
                    bookingData.guestCount = parseInt(bookingData.guestCount) || 1;
                    
                    // Update tampilan
                    updatePaymentDisplay();
                    
                } catch (error) {
                    console.error('Error parsing booking data:', error);
                    showNotification('Error loading data: ' + error.message, 'error');
                }
            } else {
                // Testing
                console.log('No booking data found. Generating dummy data for TESTING...');
                showNotification('TEST MODE: Data Dummy', 'warning');
                generateDummyBookingData();
                updateDisplay();
            }
        }

        // ========== GENERATE DUMMY BOOKING DATA (TESTING) ==========
        function generateDummyBookingData() {
            const today = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(tomorrow.getDate() + 1);
            const nextDay = new Date(today);
            nextDay.setDate(nextDay.getDate() + 3);
            
            Object.assign(bookingData, {
                roomName: "Single Room (Test Mode)",
                roomType: "single", // Must match a valid ID in 'kamar' table
                roomImage: "https://images.unsplash.com/photo-1631049307264-da0ec9d70304?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80",
                roomPrice: 750000,
                checkInDate: tomorrow.toISOString().split('T')[0],
                checkOutDate: nextDay.toISOString().split('T')[0],
                guestCount: 1,
                nightCount: 2,
                taxPercentage: 10,
                adminFee: 50000,
                
                customerName: "Test User",
                customerEmail: "test@example.com",
                customerPhone: "08123456789",
                bookingId: "DEMO-" + Math.floor(Math.random() * 10000)
            });
        }

        // ========== UPDATE DISPLAY ==========
        function updatePaymentDisplay() {
            const totals = calculateTotal();
            
            // Isi data pemesanan
            document.getElementById('roomName').textContent = bookingData.roomName;
            document.getElementById('roomPrice').textContent = formatRupiah(bookingData.roomPrice * bookingData.nightCount);
            document.getElementById('subtotalPrice').textContent = formatRupiah(totals.subtotal);
            document.getElementById('taxAmount').textContent = formatRupiah(totals.taxAmount);
            document.getElementById('totalPrice').textContent = formatRupiah(totals.total);
            document.getElementById('paymentAmount').textContent = formatRupiah(totals.total);
            
            // Update image
            if (bookingData.roomImage) {
                document.getElementById('orderItemImage').src = bookingData.roomImage;
                document.getElementById('orderItemImage').alt = bookingData.roomName;
            }
            
            // Update tanggal
            document.getElementById('checkInDate').textContent = formatDateForDisplay(bookingData.checkInDate);
            document.getElementById('checkOutDate').textContent = formatDateForDisplay(bookingData.checkOutDate);
            document.getElementById('guestCount').textContent = `${bookingData.guestCount} Tamu`;
            document.getElementById('nightCount').textContent = `${bookingData.nightCount} Malam`;
            
            // Isi data pelanggan
            document.getElementById('customerName').textContent = bookingData.customerName;
            document.getElementById('customerEmail').textContent = bookingData.customerEmail;
            document.getElementById('customerPhone').textContent = bookingData.customerPhone;
            document.getElementById('bookingId').textContent = bookingData.bookingId;
            
            // Generate Virtual Account Number
            const vaNumber = `880${Math.floor(1000000000000 + Math.random() * 9000000000000)}`;
            document.getElementById('vaNumber').textContent = vaNumber;
        }

        // ========== PAYMENT TABS FUNCTIONALITY ==========
        function setupPaymentTabs() {
            const tabs = document.querySelectorAll('.payment-tab');
            const tabContents = document.querySelectorAll('.payment-tab-content');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Remove active class from all tabs and contents
                    tabs.forEach(t => t.classList.remove('active'));
                    tabContents.forEach(c => c.classList.remove('active'));
                    
                    // Add active class to clicked tab
                    this.classList.add('active');
                    
                    // Show corresponding content
                    const tabId = this.getAttribute('data-tab');
                    document.getElementById(`${tabId}Tab`).classList.add('active');
                });
            });
        }

        // ========== METHOD CARDS FUNCTIONALITY ==========
        function setupMethodCards() {
            const methodCards = document.querySelectorAll('.method-card');
            
            methodCards.forEach(card => {
                card.addEventListener('click', function() {
                    // Remove active class from all cards in same tab
                    const currentTab = this.closest('.payment-tab-content');
                    const cardsInTab = currentTab.querySelectorAll('.method-card');
                    cardsInTab.forEach(c => c.classList.remove('active'));
                    
                    // Add active class to clicked card
                    this.classList.add('active');
                    
                    // Update payment instruction based on selected method
                    const method = this.getAttribute('data-method');
                    updatePaymentInstruction(method);
                });
            });
        }

        function updatePaymentInstruction(method) {
            const instructionDiv = document.querySelector('#bankInstruction, #ewalletInstruction');
            if (!instructionDiv) return;
            
            const totals = calculateTotal();
            
            if (['bca', 'mandiri', 'bni'].includes(method)) {
                // Generate new VA number
                const vaNumber = `880${Math.floor(1000000000000 + Math.random() * 9000000000000)}`;
                document.getElementById('vaNumber').textContent = vaNumber;
                
                instructionDiv.innerHTML = `
                    <p><strong>1.</strong> Pilih menu Transfer di ATM/Internet Banking/Mobile Banking</p>
                    <p><strong>2.</strong> Masukkan nomor Virtual Account: <strong>${vaNumber}</strong></p>
                    <p><strong>3.</strong> Masukkan jumlah yang harus dibayar: <strong>${formatRupiah(totals.total)}</strong></p>
                    <p><strong>4.</strong> Konfirmasi pembayaran</p>
                    <p><strong>5.</strong> Simpan bukti transfer Anda</p>
                `;
            } else if (['gopay', 'ovo', 'dana'].includes(method)) {
                instructionDiv.innerHTML = `
                    <p><strong>1.</strong> Buka aplikasi ${method.charAt(0).toUpperCase() + method.slice(1)} di ponsel Anda</p>
                    <p><strong>2.</strong> Pilih menu Bayar/Scan QR</p>
                    <p><strong>3.</strong> Scan QR Code yang akan muncul setelah klik "Bayar Sekarang"</p>
                    <p><strong>4.</strong> Konfirmasi pembayaran di aplikasi</p>
                    <p><strong>5.</strong> Kembali ke halaman ini untuk konfirmasi</p>
                `;
            }
        }

        // ========== PAY BUTTON FUNCTIONALITY ==========
        function setupPayButton() {
            const payButton = document.getElementById('payButton');
            
            payButton.addEventListener('click', function() {
                // Validasi kartu kredit jika tab kartu kredit aktif
                const creditTabActive = document.querySelector('#creditTab').classList.contains('active');
                if (creditTabActive) {
                    if (!validateCreditCard()) {
                        return;
                    }
                }
                
                // Show processing state
                this.disabled = true;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                
                // Prepare API payload
                const payload = {
                    ...bookingData, // from Global/LocalStorage logic in payment section
                    paymentMethod: getSelectedPaymentMethod(),
                    paymentStatus: 'paid' // Or pending
                };
                
                // === TEST MODE BYPASS ===
                /* 
                if (payload.bookingId && payload.bookingId.toString().startsWith('TEST-')) {
                    console.log('TEST MODE: Bypassing API call for', payload.bookingId);
                    
                    setTimeout(() => {
                        // Mock Success Response
                        const paymentData = {
                            ...payload,
                            paymentDate: new Date().toISOString(),
                            paymentStatus: 'completed',
                            paymentAmount: calculateTotal().total
                        };
                        
                        localStorage.setItem('ferdyluxe_payment', JSON.stringify(paymentData));
                        
                        showNotification('TEST MODE: Pembayaran Berhasil! Mengalihkan...', 'success');
                        
                        setTimeout(() => {
                            window.location.href = 'confirmation.php?bookingId=' + payload.bookingId;
                        }, 1500);
                    }, 1500);
                    return;
                }
                */
                // ========================
                
                // Call API
                fetch('api/proses_pesanan.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Simpan data pembayaran sukses ke localStorage untuk konfirmasi page
                        const paymentData = {
                            ...payload,
                            bookingId: data.bookingId, // Use ID from DB
                            paymentDate: new Date().toISOString(),
                            paymentStatus: 'completed',
                            paymentAmount: data.amount || calculateTotal().total
                        };
                        
                        localStorage.setItem('ferdyluxe_payment', JSON.stringify(paymentData));
                        
                        showNotification('Pembayaran berhasil! Mengalihkan...', 'success');
                        
                        // Redirect ke halaman konfirmasi
                        setTimeout(() => {
                            window.location.href = 'confirmation.php?bookingId=' + data.bookingId;
                        }, 1500);
                    } else {
                        throw new Error(data.message || 'Gagal memproses pesanan');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Terjadi kesalahan: ' + error.message, 'error');
                    this.disabled = false;
                    this.innerHTML = 'Bayar Sekarang';
                });
            });
        }

        // ========== VALIDASI KARTU KREDIT ==========
        function validateCreditCard() {
            const cardNumber = document.getElementById('cardNumber').value.replace(/\s/g, '');
            const cardExpiry = document.getElementById('cardExpiry').value;
            const cardCVC = document.getElementById('cardCVC').value;
            const cardName = document.getElementById('cardName').value;
            
            // Validasi nomor kartu (TEST MODE: Minimal 3 digit)
            /* 
            if (cardNumber.length < 3) {
                showNotification('Nomor kartu minimal 3 digit (Test Mode)', 'error');
                return false;
            }
            */
            
            // Bypass validation for simple project
            return true;
        }

        // ========== GET SELECTED PAYMENT METHOD ==========
        function getSelectedPaymentMethod() {
            const activeTab = document.querySelector('.payment-tab.active').getAttribute('data-tab');
            const activeCard = document.querySelector('.method-card.active');
            
            if (activeCard) {
                const method = activeCard.getAttribute('data-method');
                switch(method) {
                    case 'bca': return 'Transfer Bank BCA';
                    case 'mandiri': return 'Transfer Bank Mandiri';
                    case 'bni': return 'Transfer Bank BNI';
                    case 'gopay': return 'GoPay';
                    case 'ovo': return 'OVO';
                    case 'dana': return 'DANA';
                    default: return 'Kartu Kredit';
                }
            }
            
            return activeTab === 'credit' ? 'Kartu Kredit' : 'Transfer Bank';
        }

        // ========== CARD INPUT FORMATTING ==========
        function setupCardFormatting() {
            const cardNumberInput = document.getElementById('cardNumber');
            const cardExpiryInput = document.getElementById('cardExpiry');
            
            if (cardNumberInput) {
                cardNumberInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    value = value.replace(/(\d{4})/g, '$1 ').trim();
                    e.target.value = value.substring(0, 19);
                });
            }
            
            if (cardExpiryInput) {
                cardExpiryInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length >= 2) {
                        value = value.substring(0, 2) + '/' + value.substring(2, 4);
                    }
                    e.target.value = value.substring(0, 5);
                });
            }
        }

        // ========== AUTO-FILL TEST DATA ==========
        window.fillCreditCardTest = function() {
            document.getElementById('cardNumber').value = '4242 4242 4242 4242';
            document.getElementById('cardExpiry').value = '12/25';
            document.getElementById('cardCVC').value = '123';
            document.getElementById('cardName').value = 'TEST USER';
        };

        // ========== NOTIFICATION FUNCTION ==========
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const notificationText = document.getElementById('notificationText');
            
            notificationText.textContent = message;
            notification.style.display = 'block';
            
            // Set background color based on type
            notification.style.background = type === 'error' ? '#d32f2f' : '#4b2c20';
            
            // Auto hide after 5 seconds
            setTimeout(() => {
                notification.style.display = 'none';
            }, 5000);
        }

        // ========== INITIALIZE PAGE ==========
        // ========== INITIALIZE PAGE ==========
        document.addEventListener('DOMContentLoaded', function() {
            // Only run on payment page
            if (!document.querySelector('.payment-container')) return;

            // Load booking data
            loadBookingData();
            
            // Setup payment tabs
            setupPaymentTabs();
            
            // Setup method cards
            setupMethodCards();
            
            // Setup card formatting
            setupCardFormatting();
            
            // Setup pay button
            setupPayButton();
        });

// =========================================
//            PAGINATION LOGIC              
// =========================================

$(document).ready(function() {
    const ITEMS_PER_PAGE = 3;

    // Initialize pagination for hotels
    // Pagination akan di-init setelah data fetch selesai -> DISABLED for PHP SSR
    // if (typeof initPagination === 'function') { ... }

    // Initialize pagination for villas
    // initPagination('villa', '#villasContainer', '#villasPagination');
    // DISABLED: Using PHP SSR for content rendering

    window.initPagination = function(type, containerId, paginationId) {
        let currentPage = 1;
        
        // Filter data based on type (hotel or villa)
        const filteredData = searchData.filter(item => item.type === type);
        
        // Render initial page
        renderPage(filteredData, currentPage, containerId);
        renderPaginationControls(filteredData.length, currentPage, paginationId);

        // Handle pagination clicks
        $(document).on('click', `${paginationId} .pagination-btn`, function() {
            if ($(this).hasClass('disabled') || $(this).hasClass('active')) return;

            const action = $(this).data('action');
            const totalPages = Math.ceil(filteredData.length / ITEMS_PER_PAGE);

            if (action === 'prev') {
                currentPage = Math.max(1, currentPage - 1);
            } else if (action === 'next') {
                currentPage = Math.min(totalPages, currentPage + 1);
            } else {
                currentPage = parseInt(action);
            }

            // Animate scroll to top of section with offset
            const sectionId = type === 'hotel' ? '#rooms' : '#villas';
            $('html, body').animate({
                scrollTop: $(sectionId).offset().top - 100
            }, 500);

            // Render new page
            renderPage(filteredData, currentPage, containerId);
            renderPaginationControls(filteredData.length, currentPage, paginationId);
        });
    }

    function renderPage(data, page, containerId) {
        const start = (page - 1) * ITEMS_PER_PAGE;
        const end = start + ITEMS_PER_PAGE;
        const pageData = data.slice(start, end);
        
        const container = $(containerId);
        container.empty(); // Clear existing content
        container.hide().fadeIn(500); // Fade in animation

        if (pageData.length === 0) {
            container.html('<p class="text-center">Tidak ada data tersedia.</p>');
            return;
        }

        pageData.forEach(item => {
            const priceFormatted = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(item.price);
            
            // Determine rating stars
            let starsHtml = '';
            const fullStars = Math.floor(item.rating);
            const hasHalfStar = item.rating % 1 !== 0;
            
            for (let i = 0; i < fullStars; i++) {
                starsHtml += '<i class="fas fa-star"></i>';
            }
            if (hasHalfStar) {
                starsHtml += '<i class="fas fa-star-half-alt"></i>';
            }

            const html = `
                <div class="room-card" data-type="${item.id}" data-name="${item.name}" data-price="${item.price}">
                    <img src="${item.img}" alt="${item.name}">
                    <div class="room-card-content">
                        <h3>${item.name}</h3>
                        <div class="room-rating">
                            ${starsHtml}
                        </div>
                        <p>${item.description.substring(0, 100)}...</p>
                        <button class="btn-detail" onclick="openDetailPage('${item.id}')">
                            <i class="fas fa-info-circle"></i> Lihat Detail & Pesan
                        </button>
                    </div>
                </div>
            `;
            
            container.append(html);
        });
    }

    function renderPaginationControls(totalItems, currentPage, paginationId) {
        const container = $(paginationId);
        const totalPages = Math.ceil(totalItems / ITEMS_PER_PAGE);
        
        if (totalPages <= 1) {
            container.empty();
            return;
        }

        let html = '';

        // Previous Button
        html += `
            <button class="pagination-btn ${currentPage === 1 ? 'disabled' : ''}" data-action="prev">
                <i class="fas fa-chevron-left"></i>
            </button>
        `;

        // Page Numbers
        for (let i = 1; i <= totalPages; i++) {
            html += `
                <button class="pagination-btn ${currentPage === i ? 'active' : ''}" data-action="${i}">
                    ${i}
                </button>
            `;
        }

        // Next Button
        html += `
            <button class="pagination-btn ${currentPage === totalPages ? 'disabled' : ''}" data-action="next">
                <i class="fas fa-chevron-right"></i>
            </button>
        `;

        container.html(html);
    }
});
