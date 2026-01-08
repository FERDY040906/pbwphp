<?php
session_start();
require_once 'config/koneksi.php'; // DB Connection
require 'includes/header.php';

// Fetch all rooms from database
try {
    $stmt = $pdo->query("SELECT * FROM kamar ORDER BY tipe, harga ASC");
    $all_rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $all_rooms = [];
    // Log error or handle gracefully
}

?>

<!-- Search Bar -->
<div class="search-container" id="searchContainer">
    <div class="search-box">
        <input type="text" class="search-input" id="searchInput" placeholder="Cari kamar hotel atau villa...">
        <button class="search-btn" id="searchBtn">
            <i class="fas fa-search"></i> Cari
        </button>
    </div>
    <div class="search-results" id="searchResults">
        <!-- Search results will appear here -->
    </div>
</div>

<!-- Hero Section -->
<section id="hero" class="hero-section">
    <div class="hero-bg"></div>
    <div class="overlay"></div>
    <div class="hero-content container">
        <h1 class="hero-title">FERDYLUXE</h1>
        <p class="hero-subtitle">Pengalaman Menginap Mewah yang Tak Terlupakan</p>
    </div>
</section>

<!-- About Section -->
<section id="about" class="about-section">
    <div class="section-bg"></div>
    <div class="container">
        <div class="section-header">
            <h2 class="section-title light">Tentang Kami</h2>
            <div class="about-content">
                <p>FERDYLUXE adalah destinasi mewah untuk pengalaman menginap yang tak terlupakan. Kami
                    menggabungkan kemewahan modern dengan kenyamanan tradisional untuk menciptakan suasana yang
                    istimewa bagi setiap tamu.</p>
                <p>Dengan koleksi kamar hotel dan villa pribadi yang eksklusif, kami menawarkan privasi, kenyamanan,
                    dan pelayanan terbaik. Setiap properti kami dirancang dengan perhatian terhadap detail untuk
                    memastikan pengalaman menginap yang sempurna.</p>
                <p>Tim kami yang profesional siap melayani Anda 24/7 dengan standar pelayanan tertinggi. Dari kamar
                    hotel yang elegan hingga villa pribadi dengan pemandangan menakjubkan, FERDYLUXE adalah pilihan
                    utama untuk liburan mewah Anda.</p>
            </div>
        </div>
    </div>
</section>

<!-- Rooms Section -->
<section id="rooms" class="rooms-section">
    <div class="section-bg"></div>
    <div class="container">
        <div class="section-header">
            <h2 class="section-title light">Koleksi Kamar Hotel Kami</h2>
            <p class="section-desc">Temukan kenyamanan dan kemewahan di setiap kamar hotel kami yang dirancang
                khusus untuk pengalaman terbaik.</p>
        </div>

        <div class="rooms-grid" id="roomsContainer">
            <?php foreach ($all_rooms as $room): ?>
                <?php if ($room['tipe'] === 'hotel'): ?>
                    <div class="room-card" data-type="<?php echo htmlspecialchars($room['id']); ?>"
                        data-name="<?php echo htmlspecialchars($room['nama']); ?>"
                        data-price="<?php echo htmlspecialchars($room['harga']); ?>">
                        <img src="<?php echo htmlspecialchars($room['gambar_utama']); ?>"
                            alt="<?php echo htmlspecialchars($room['nama']); ?>">
                        <div class="room-card-content">
                            <h3><?php echo htmlspecialchars($room['nama']); ?></h3>
                            <div class="room-rating">
                                <?php
                                $fullStars = floor($room['rating']);
                                $hasHalfStar = ($room['rating'] - $fullStars) >= 0.5;
                                for ($i = 0; $i < $fullStars; $i++)
                                    echo '<i class="fas fa-star"></i>';
                                if ($hasHalfStar)
                                    echo '<i class="fas fa-star-half-alt"></i>';
                                ?>
                            </div>
                            <!-- Format Price IDR -->
                            <p class="price"
                                style="color: #c09e5b; font-weight: bold; font-size: 1.1em; margin-bottom: 0.5rem;">
                                <?php echo "Rp " . number_format($room['harga'], 0, ',', '.'); ?> / malam
                            </p>
                            <p><?php echo htmlspecialchars(substr($room['deskripsi'], 0, 100)) . '...'; ?></p>
                            <button class="btn-detail" onclick="openDetailPage('<?php echo $room['id']; ?>')">
                                <i class="fas fa-info-circle"></i> Lihat Detail & Pesan
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <div id="roomsPagination" class="pagination-container"></div>
    </div>
</section>

<!-- Villas Section -->
<section id="villas" class="villas-section">
    <div class="section-bg"></div>
    <div class="container">
        <div class="section-header">
            <h2 class="section-title light">Koleksi Villa Kami</h2>
            <p class="section-desc">Nikmati privasi dan keindahan alam di villa mewah kami yang eksklusif dengan
                pemandangan spektakuler.</p>
        </div>

        <div class="rooms-grid" id="villasContainer">
            <?php foreach ($all_rooms as $room): ?>
                <?php if ($room['tipe'] === 'villa'): ?>
                    <div class="room-card" data-type="<?php echo htmlspecialchars($room['id']); ?>"
                        data-name="<?php echo htmlspecialchars($room['nama']); ?>"
                        data-price="<?php echo htmlspecialchars($room['harga']); ?>">
                        <img src="<?php echo htmlspecialchars($room['gambar_utama']); ?>"
                            alt="<?php echo htmlspecialchars($room['nama']); ?>">
                        <div class="room-card-content">
                            <h3><?php echo htmlspecialchars($room['nama']); ?></h3>
                            <div class="room-rating">
                                <?php
                                $fullStars = floor($room['rating']);
                                $hasHalfStar = ($room['rating'] - $fullStars) >= 0.5;
                                for ($i = 0; $i < $fullStars; $i++)
                                    echo '<i class="fas fa-star"></i>';
                                if ($hasHalfStar)
                                    echo '<i class="fas fa-star-half-alt"></i>';
                                ?>
                            </div>
                            <!-- Format Price IDR -->
                            <p class="price"
                                style="color: #c09e5b; font-weight: bold; font-size: 1.1em; margin-bottom: 0.5rem;">
                                <?php echo "Rp " . number_format($room['harga'], 0, ',', '.'); ?> / malam
                            </p>
                            <p><?php echo htmlspecialchars(substr($room['deskripsi'], 0, 100)) . '...'; ?></p>
                            <button class="btn-detail" onclick="openDetailPage('<?php echo $room['id']; ?>')">
                                <i class="fas fa-info-circle"></i> Lihat Detail & Pesan
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <div id="villasPagination" class="pagination-container"></div>
    </div>
</section>

<!-- Gallery/Facilities Section -->
<section id="gallery" class="gallery-section">
    <div class="section-bg"></div>
    <div class="container">
        <div class="section-header">
            <h2 class="section-title light">Fasilitas & Galeri</h2>
            <p class="section-desc">Jelajahi fasilitas lengkap dan keindahan setiap sudut FERDYLUXE.</p>
        </div>

        <div class="gallery-filter">
            <button class="filter-btn active" data-filter="all">Semua Fasilitas</button>
            <button class="filter-btn" data-filter="hotel">Hotel</button>
            <button class="filter-btn" data-filter="villa">Villa</button>
            <button class="filter-btn" data-filter="restaurant">Restoran</button>
            <button class="filter-btn" data-filter="wellness">Wellness</button>
            <button class="filter-btn" data-filter="recreation">Rekreasi</button>
        </div>

        <div class="gallery-grid" id="facilitiesGallery">
            <!-- Hotel Facilities -->
            <div class="gallery-item" data-category="hotel" onclick="openFacilities('hotel')">
                <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                    alt="Hotel Lobby">
                <div class="gallery-overlay">
                    <h4>Hotel Lobby Mewah</h4>
                    <p>Lobby dengan desain mewah dan pelayanan premium</p>
                </div>
            </div>

            <div class="gallery-item" data-category="hotel" onclick="openFacilities('hotel')">
                <img src="https://images.unsplash.com/photo-1584132967334-10e028bd69f7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                    alt="Restoran Hotel">
                <div class="gallery-overlay">
                    <h4>Restoran & Cafe</h4>
                    <p>Restoran dengan berbagai pilihan menu internasional</p>
                </div>
            </div>

            <!-- Villa Facilities -->
            <div class="gallery-item" data-category="villa" onclick="openFacilities('villa')">
                <img src="https://images.unsplash.com/photo-1613977257363-707ba9348227?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                    alt="Villa Pool">
                <div class="gallery-overlay">
                    <h4>Private Pool Villa</h4>
                    <p>Villa dengan kolam renang pribadi yang eksklusif</p>
                </div>
            </div>

            <!-- Wellness Facilities -->
            <div class="gallery-item" data-category="wellness" onclick="openFacilities('wellness')">
                <img src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                    alt="Spa">
                <div class="gallery-overlay">
                    <h4>Spa & Wellness Center</h4>
                    <p>Fasilitas spa lengkap untuk relaksasi total</p>
                </div>
            </div>

            <!-- Recreation Facilities -->
            <div class="gallery-item" data-category="recreation" onclick="openFacilities('recreation')">
                <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                    alt="Swimming Pool">
                <div class="gallery-overlay">
                    <h4>Kolam Renang</h4>
                    <p>Kolam renang utama dengan pemandangan indah</p>
                </div>
            </div>

            <div class="gallery-item" data-category="recreation" onclick="openFacilities('recreation')">
                <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                    alt="Fitness Center">
                <div class="gallery-overlay">
                    <h4>Fitness Center</h4>
                    <p>Gym modern dengan peralatan terbaru</p>
                </div>
            </div>

            <div class="gallery-item" data-category="restaurant" onclick="openFacilities('restaurant')">
                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                    alt="Fine Dining">
                <div class="gallery-overlay">
                    <h4>Fine Dining Restaurant</h4>
                    <p>Restoran fine dining dengan chef ternama</p>
                </div>
            </div>

            <div class="gallery-item" data-category="hotel" onclick="openFacilities('hotel')">
                <img src="https://images.unsplash.com/photo-1568495248636-6432b97bd949?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2074&q=80"
                    alt="Conference Room">
                <div class="gallery-overlay">
                    <h4>Conference & Meeting Room</h4>
                    <p>Ruang meeting modern untuk acara bisnis</p>
                </div>
            </div>
        </div>

        <!-- Restaurant Facilities Section -->
        <div class="restaurant-facilities">
            <h3 class="section-title light" style="margin-bottom: 2rem;">Fasilitas Restoran Kami</h3>
            <div class="restaurant-grid">
                <!-- Main Restaurant -->
                <div class="restaurant-card">
                    <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                        alt="Main Restaurant" class="restaurant-img">
                    <div class="restaurant-info">
                        <h4>Restoran Utama "La Grande Table"</h4>
                        <p>Restoran mewah dengan menu international dari chef berpengalaman. Menyajikan breakfast
                            buffet, lunch, dan dinner dengan bahan-bahan premium.</p>
                        <div class="restaurant-features">
                            <span class="restaurant-feature"><i class="fas fa-utensils"></i> International
                                Cuisine</span>
                            <span class="restaurant-feature"><i class="fas fa-wine-glass-alt"></i> Wine
                                Selection</span>
                            <span class="restaurant-feature"><i class="fas fa-music"></i> Live Music</span>
                        </div>
                    </div>
                </div>

                <!-- Pool Bar -->
                <div class="restaurant-card">
                    <img src="https://images.unsplash.com/photo-1578474846511-04ba529f0b88?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                        alt="Pool Bar" class="restaurant-img">
                    <div class="restaurant-info">
                        <h4>Pool Bar "Aqua Lounge"</h4>
                        <p>Bar tepi kolam dengan menu minuman tropis, cocktail spesial, dan makanan ringan. Tempat
                            sempurna untuk bersantai sambil menikmati pemandangan.</p>
                        <div class="restaurant-features">
                            <span class="restaurant-feature"><i class="fas fa-cocktail"></i> Tropical Drinks</span>
                            <span class="restaurant-feature"><i class="fas fa-sun"></i> Pool View</span>
                            <span class="restaurant-feature"><i class="fas fa-umbrella-beach"></i> Casual
                                Dining</span>
                        </div>
                    </div>
                </div>

                <!-- Rooftop Restaurant -->
                <div class="restaurant-card">
                    <img src="https://images.unsplash.com/photo-1559925393-8be0ec4767c8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2071&q=80"
                        alt="Rooftop Restaurant" class="restaurant-img">
                    <div class="restaurant-info">
                        <h4>Rooftop Restaurant "Sky View"</h4>
                        <p>Restoran rooftop dengan pemandangan kota 360°. Menyajikan fine dining experience dengan
                            menu fusion dan wine pairing eksklusif.</p>
                        <div class="restaurant-features">
                            <span class="restaurant-feature"><i class="fas fa-star"></i> Fine Dining</span>
                            <span class="restaurant-feature"><i class="fas fa-city"></i> City View</span>
                            <span class="restaurant-feature"><i class="fas fa-sunset"></i> Sunset Dinner</span>
                        </div>
                    </div>
                </div>

                <!-- Lobby Lounge -->
                <div class="restaurant-card">
                    <img src="https://images.unsplash.com/photo-1567690187548-f07b1d7bf5a9?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2071&q=80"
                        alt="Lobby Lounge" class="restaurant-img">
                    <div class="restaurant-info">
                        <h4>Lobby Lounge "The Grand"</h4>
                        <p>Lounge elegan di lobby utama dengan live piano music, afternoon tea service, dan
                            selection of premium coffee & tea dari seluruh dunia.</p>
                        <div class="restaurant-features">
                            <span class="restaurant-feature"><i class="fas fa-coffee"></i> Premium Coffee</span>
                            <span class="restaurant-feature"><i class="fas fa-music"></i> Live Piano</span>
                            <span class="restaurant-feature"><i class="fas fa-clock"></i> 24 Hours</span>
                        </div>
                    </div>
                </div>

                <!-- Beachfront Restaurant -->
                <div class="restaurant-card">
                    <img src="https://images.unsplash.com/photo-1590846406792-0adc7f938f1d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2053&q=80"
                        alt="Beachfront Restaurant" class="restaurant-img">
                    <div class="restaurant-info">
                        <h4>Beachfront Restaurant "Ocean Breeze"</h4>
                        <p>Restoran tepat di pinggir pantai dengan menu seafood segar. Pengalaman makan dengan suara
                            ombak dan angin laut yang sepoi-sepoi.</p>
                        <div class="restaurant-features">
                            <span class="restaurant-feature"><i class="fas fa-fish"></i> Fresh Seafood</span>
                            <span class="restaurant-feature"><i class="fas fa-umbrella-beach"></i> Beachfront</span>
                            <span class="restaurant-feature"><i class="fas fa-fire"></i> BBQ Night</span>
                        </div>
                    </div>
                </div>

                <!-- Private Dining -->
                <div class="restaurant-card">
                    <img src="https://images.unsplash.com/photo-1559925393-8be0ec4767c8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2071&q=80"
                        alt="Private Dining" class="restaurant-img">
                    <div class="restaurant-info">
                        <h4>Private Dining Room</h4>
                        <p>Ruang makan privat untuk acara khusus, romantis dinner, atau meeting bisnis. Dilengkapi
                            dengan pelayanan pribadi dan menu customized.</p>
                        <div class="restaurant-features">
                            <span class="restaurant-feature"><i class="fas fa-user-tie"></i> Private Service</span>
                            <span class="restaurant-feature"><i class="fas fa-heart"></i> Romantic Setting</span>
                            <span class="restaurant-feature"><i class="fas fa-users"></i> Group Events</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Booking & Contact Section -->
<section id="booking-contact" class="booking-contact-section">
    <div class="section-bg"></div>
    <div class="container">
        <div class="section-header">
            <h2 class="section-title light">Pesan Sekarang & Hubungi Kami</h2>
        </div>
        <div class="booking-contact-container">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="booking-form-container">
                    <h3>Formulir Pemesanan</h3>
                    <form id="bookingForm" class="booking-form">
                        <!-- Tanggal Check-in -->
                        <div class="form-group full-width">
                            <label for="check-in"><i class="fas fa-calendar-check"></i> Tanggal Check-in</label>
                            <input type="date" id="check-in" name="check-in" required>
                        </div>

                        <!-- Tanggal Check-out -->
                        <div class="form-group full-width">
                            <label for="check-out"><i class="fas fa-calendar-times"></i> Tanggal Check-out</label>
                            <input type="date" id="check-out" name="check-out" required>
                        </div>

                        <!-- Jumlah Tamu -->
                        <div class="form-group half-width">
                            <label for="guests"><i class="fas fa-users"></i> Jumlah Tamu</label>
                            <input type="number" id="guests" name="guests" min="1" max="10" required>
                        </div>

                        <!-- Tipe Kamar/Villa -->
                        <div class="form-group half-width">
                            <label for="room-type"><i class="fas fa-bed"></i> Tipe Kamar/Villa</label>
                            <select id="room-type" name="room-type" required>
                                <option value="">Pilih Tipe Kamar/Villa</option>
                                <option value="single">Single Room</option>
                                <option value="deluxe">Deluxe Room</option>
                                <option value="suite">Suite Room</option>
                                <option value="family">Family Room</option>
                                <option value="executive">Executive Room</option>
                                <option value="presidential">Presidential Suite</option>
                                <option value="villa-tropical">Villa Tropis</option>
                                <option value="villa-ocean">Villa Pemandangan Laut</option>
                                <option value="villa-bali">Villa Bali Style</option>
                                <option value="villa-modern">Villa Modern Minimalis</option>
                                <option value="villa-mountain">Villa Pegunungan</option>
                                <option value="villa-luxury">Villa Luxury Ultimate</option>
                            </select>
                        </div>

                        <!-- Nama Lengkap -->
                        <div class="form-group full-width">
                            <label for="name"><i class="fas fa-user"></i> Nama Lengkap</label>
                            <input type="text" id="name" name="name" required>
                        </div>

                        <!-- Email -->
                        <div class="form-group half-width">
                            <label for="email"><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <!-- Nomor Telepon -->
                        <div class="form-group half-width">
                            <label for="phone"><i class="fas fa-phone"></i> Nomor Telepon</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>

                        <!-- Pesan Khusus (Opsional) -->
                        <div class="form-group full-width">
                            <label for="message"><i class="fas fa-comment"></i> Pesan Khusus (Opsional)</label>
                            <textarea id="message" name="message" rows="3"
                                placeholder="Permintaan khusus atau catatan tambahan..."></textarea>
                        </div>

                        <button type="submit" class="btn-submit">
                            <i class="fas fa-lock"></i> Lanjutkan ke Pembayaran
                        </button>
                    </form>
                </div>
            <?php endif; ?>


            <div class="contact-info">
                <h3>Hubungi Kami</h3>
                <p><i class="fas fa-map-marker-alt"></i> <strong>Alamat:</strong> Semarang Kota, Jawa Tengah</p>
                <p><i class="fas fa-phone"></i> <strong>Telepon:</strong> +62 852 9025 9567</p>
                <p><i class="fas fa-envelope"></i> <strong>Email:</strong> info@ferdyluxe.com</p>
                <p><i class="fas fa-clock"></i> <strong>Jam Operasional:</strong> 24/7</p>
                <p><i class="fas fa-wifi"></i> <strong>Support:</strong> WhatsApp & Email</p>

                <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.2);">
                    <h4 style="margin-bottom: 1rem;">Kenapa Memilih Kami?</h4>
                    <p><i class="fas fa-check-circle"></i> Konfirmasi Instan</p>
                    <p><i class="fas fa-check-circle"></i> Pembayaran Aman</p>
                    <p><i class="fas fa-check-circle"></i> Bantuan 24 Jam</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>

<!-- ========== DETAIL PAGE ========== -->
<div id="detailPage" class="detail-page">
    <div class="detail-header">
        <nav class="detail-nav container">
            <button class="detail-back" onclick="closeDetailPage()">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            <h2 class="detail-title" id="detailPageTitle">Detail Kamar</h2>
            <button class="detail-book-btn" onclick="bookFromDetailPage()">
                <i class="fas fa-calendar-check"></i> Pesan Sekarang
            </button>
        </nav>
    </div>

    <div class="detail-content">
        <!-- IMPROVED GALLERY SECTION -->
        <div class="detail-gallery">
            <div class="main-image-container">
                <img id="mainImage" src="" alt="Room Image" class="main-image">
                <div class="detail-hero-overlay">
                    <h3 id="detailRoomName">Single Room</h3>
                    <div class="detail-rating" id="detailRating">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <div class="detail-price" id="detailPrice">Rp 750.000 / malam</div>
                </div>
                <div class="gallery-nav">
                    <button class="gallery-nav-btn" onclick="changeImage(-1)">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="gallery-nav-btn" onclick="changeImage(1)">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
            <div class="thumbnail-gallery" id="thumbnailGallery">
                <!-- Thumbnails will be populated here -->
            </div>
        </div>

        <div class="detail-main">
            <div class="detail-description">
                <h3>Tentang Akomodasi</h3>
                <p id="detailDescription">Deskripsi kamar akan muncul di sini.</p>

                <div class="facilities-section">
                    <h3>Fasilitas Lengkap</h3>
                    <div class="facilities-grid" id="detailFacilities">
                        <!-- Facilities will be populated here -->
                    </div>
                </div>
            </div>

            <div class="detail-highlights" id="detailHighlights">
                <!-- Highlights will be populated here -->
            </div>
        </div>
    </div>

    <div class="detail-actions">
        <div class="action-price">
            <span style="display: block; font-size: 0.9rem; font-weight: normal; color: #666;">Mulai dari</span>
            <span id="actionPrice">Rp 750.000</span>
            <span>/ malam</span>
        </div>
        <div class="action-buttons">
            <button class="btn-action btn-inquiry" onclick="showInquiryModal()">
                <i class="fas fa-envelope"></i> Tanya Dulu
            </button>
            <button class="btn-action btn-book" onclick="bookFromDetailPage()">
                <i class="fas fa-check-circle"></i> Pesan Sekarang
            </button>
        </div>
    </div>
</div>

<!-- FACILITIES MODAL -->
<div id="facilitiesModal" class="facilities-modal">
    <div class="facilities-content">
        <div class="facilities-header">
            <h2 id="facilitiesTitle">Fasilitas Hotel</h2>
            <button class="close-facilities" onclick="closeFacilities()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="facilities-body" id="facilitiesContent">
            <!-- Content will be populated by JS -->
        </div>
    </div>
</div>

<!-- INQUIRY MODAL -->
<div id="inquiryModal" class="facilities-modal" style="z-index: 10001;">
    <div class="facilities-content" style="max-width: 600px;">
        <div class="facilities-header">
            <h2>Kirim Pertanyaan</h2>
            <button class="close-facilities" onclick="closeInquiryModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="facilities-body">
            <form class="booking-form" style="grid-template-columns: 1fr;">
                <div class="form-group">
                    <label>Nama Anda</label>
                    <input type="text" placeholder="Nama Lengkap" required>
                </div>
                <div class="form-group">
                    <label>Email / WhatsApp</label>
                    <input type="text" placeholder="Kontak yang bisa dihubungi" required>
                </div>
                <div class="form-group">
                    <label>Pertanyaan Anda</label>
                    <textarea rows="4" placeholder="Tulis pertanyaan Anda di sini..."></textarea>
                </div>
                <button type="submit" class="btn-submit">Kirim Pesan</button>
            </form>
        </div>
    </div>
</div>

<!-- Scripts included via footer.php -->
</body>

</html>