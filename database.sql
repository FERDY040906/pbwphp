CREATE DATABASE IF NOT EXISTS hotel_db;
USE hotel_db;

-- Tabel Pengguna (Admin dan Super Admin)
CREATE TABLE IF NOT EXISTS pengguna (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pengguna VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    nama_lengkap VARCHAR(100),
    no_hp VARCHAR(20),
    kata_sandi VARCHAR(255) NOT NULL,
    peran ENUM('admin', 'super_admin', 'user') DEFAULT 'user',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Kamar (Hotel dan Villa)
CREATE TABLE IF NOT EXISTS kamar (
    id VARCHAR(50) PRIMARY KEY,
    tipe ENUM('hotel', 'villa') NOT NULL,
    nama VARCHAR(100) NOT NULL,
    harga DECIMAL(10, 2) NOT NULL,
    deskripsi TEXT,
    rating DECIMAL(2, 1),
    gambar_utama VARCHAR(255),
    gambar_json JSON,
    fitur_json JSON,
    fasilitas_json JSON,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Pesanan
CREATE TABLE IF NOT EXISTS pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_kamar VARCHAR(50) NOT NULL,
    id_pengguna INT DEFAULT NULL,
    nama_pemesan VARCHAR(100) NOT NULL,
    email_pemesan VARCHAR(100) NOT NULL,
    no_hp_pemesan VARCHAR(20) NOT NULL,
    jumlah_tamu INT DEFAULT 2,
    tanggal_check_in DATE NOT NULL,
    tanggal_check_out DATE NOT NULL,
    total_harga DECIMAL(10, 2) NOT NULL,
    status ENUM('menunggu', 'dikonfirmasi', 'ditolak', 'dibatalkan', 'paid', 'completed') DEFAULT 'menunggu',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kamar) REFERENCES kamar(id)
);

-- Akun Default Super Admin (Pass: admin123)
-- Menggunakan MD5 sementara atau password_hash PHP default hash jika user menjalankan script ini via PHP,
-- tapi karena ini SQL murni, kita pakai placeholder hash bcrypt yang valid untuk 'admin123'.
INSERT INTO pengguna (nama_pengguna, kata_sandi, peran, nama_lengkap, email, no_hp) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin', 'Administrator System', 'admin@ferdyluxe.com', '081234567890')
ON DUPLICATE KEY UPDATE id=id;

-- SEED DATA KAMAR
-- Single Room
INSERT INTO kamar (id, tipe, nama, harga, deskripsi, rating, gambar_utama, gambar_json, fitur_json, fasilitas_json) VALUES 
('single', 'hotel', 'Single Room', 750000.00, 
'Kamar Single Room yang nyaman dan elegan, dirancang khusus untuk pelancong solo. Kamar ini menawarkan tempat tidur queen size yang nyaman, area kerja yang ergonomis, dan kamar mandi pribadi dengan shower modern.', 4.5,
'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80',
'["https://images.unsplash.com/photo-1631049307264-da0ec9d70304?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1616046229478-9901c5536a45?ixlib=rb-4.0.3&auto=format&fit=crop&w=2080&q=80", "https://images.unsplash.com/photo-1566665797739-1674de7a421a?ixlib=rb-4.0.3&auto=format&fit=crop&w=2074&q=80", "https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=2058&q=80"]',
'[{"icon":"wifi","text":"WiFi Gratis High-Speed"},{"icon":"snowflake","text":"AC dengan pengatur suhu"},{"icon":"tv","text":"TV LED 32\\" dengan channel internasional"},{"icon":"coffee","text":"Coffee maker dengan kopi premium"},{"icon":"shower","text":"Kamar mandi pribadi dengan shower"},{"icon":"lock","text":"Safe deposit box elektronik"}]',
'{"Fasilitas Kamar": ["Tempat tidur queen size", "Bantal pilihan (hard/soft)", "Lemari penyimpanan luas", "Meja kerja ergonomis", "Kursi kerja yang nyaman", "Cermin make-up dengan lighting"], "Fasilitas Kamar Mandi": ["Shower dengan tekanan air stabil", "Air panas 24 jam", "Perlengkapan mandi premium", "Hair dryer", "Bathrobe dan sandal", "Toiletries lengkap"], "Fasilitas Hiburan": ["TV LED 32\\"", "Channel TV kabel internasional", "Smart TV dengan Netflix", "Speaker Bluetooth", "Radio dengan alarm", "Port charging multiple"], "Fasilitas Lainnya": ["Mini bar (berisi)", "Air mineral gratis", "Teh dan kopi gratis", "Iron dan papan setrika", "Sewaan laptop (opsional)", "Layanan laundry 24 jam"]}'
) ON DUPLICATE KEY UPDATE id=id;

-- Deluxe Room
INSERT INTO kamar (id, tipe, nama, harga, deskripsi, rating, gambar_utama, gambar_json, fitur_json, fasilitas_json) VALUES 
('deluxe', 'hotel', 'Deluxe Room', 1500000.00,
'Deluxe Room menawarkan pengalaman menginap yang lebih luas dan mewah. Kamar ini dilengkapi dengan area duduk terpisah, balkon pribadi dengan pemandangan kota, dan kamar mandi mewah dengan bathtub.', 5.0,
'https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80',
'["https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1566665797739-1674de7a421a?ixlib=rb-4.0.3&auto=format&fit=crop&w=2074&q=80", "https://images.unsplash.com/photo-1584132967334-10e028bd69f7?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1590490360182-c33d57733427?ixlib=rb-4.0.3&auto=format&fit=crop&w=2074&q=80"]',
'[{"icon":"city","text":"Pemandangan kota spektakuler"},{"icon":"bath","text":"Bathtub dengan sistem jets"},{"icon":"couch","text":"Area duduk terpisah yang nyaman"},{"icon":"wine-bottle","text":"Minibar dengan pilihan lengkap"},{"icon":"sun","text":"Balkon pribadi"},{"icon":"cocktail","text":"Welcome drink dan buah"}]',
'{"Fasilitas Kamar": ["Tempat tidur king size", "Balkon pribadi dengan furniture", "Area duduk terpisah", "Walking closet", "Meja makan kecil", "Cermin full length"], "Fasilitas Kamar Mandi": ["Bathtub dengan sistem jets", "Shower terpisah", "Double vanity", "Heated towel rack", "Scale digital", "Toilet dengan bidet"], "Fasilitas Teknologi": ["TV LED 43\\" Smart TV", "Sound system terintegrasi", "Charging station USB-C", "Wireless charging pad", "Tablet kontrol kamar", "High-speed WiFi 1Gbps"], "Fasilitas Premium": ["Nespresso machine", "Minibar premium", "Welcome amenity", "Evening turndown service", "Butler service (opsional)", "Priority check-in/out"]}'
) ON DUPLICATE KEY UPDATE id=id;

-- Suite Room
INSERT INTO kamar (id, tipe, nama, harga, deskripsi, rating, gambar_utama, gambar_json, fitur_json, fasilitas_json) VALUES 
('suite', 'hotel', 'Suite Room', 3500000.00,
'Suite Room adalah pilihan terbaik untuk mereka yang menginginkan ruang lebih luas dan privasi maksimal. Dengan ruang tamu terpisah, kamar mandi mewah, dan semua fasilitas premium.', 5.0,
'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80',
'["https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1578683010236-d716f9a3f461?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1540518614846-7eded433c457?ixlib=rb-4.0.3&auto=format&fit=crop&w=2057&q=80"]',
'[{"icon":"couch","text":"Ruang tamu terpisah yang luas"},{"icon":"wine-glass-alt","text":"Wine cabinet dengan pilihan wine"},{"icon":"hot-tub","text":"Jacuzzi di kamar mandi"},{"icon":"user-tie","text":"Layanan butler pribadi"},{"icon":"utensils","text":"Dining area dengan meja makan"},{"icon":"desktop","text":"Ruang kerja profesional"}]',
'{"Fasilitas Utama": ["Ruang tamu terpisah 25m²", "Kamar tidur king size", "Dining area dengan meja 4 kursi", "Kitchenette lengkap", "Walk-in closet", "Balkon pribadi dengan city view"], "Kamar Mandi Mewah": ["Freestanding bathtub", "Rain shower terpisah", "Double vanity dengan marmer", "Bidet elektronik", "Heated floors", "Premium toiletries"], "Fasilitas Teknologi": ["TV LED 55\\" di ruang tamu", "TV 43\\" di kamar tidur", "Sound system surround", "Tablet kontrol kamar", "Wireless charging multi-device", "Smart mirror di kamar mandi"], "Layanan Eksklusif": ["Private check-in/out", "Butler service 24 jam", "Evening turndown service", "Shoeshine service", "Pressing service gratis", "Concierge service premium"]}'
) ON DUPLICATE KEY UPDATE id=id;

-- Family Room
INSERT INTO kamar (id, tipe, nama, harga, deskripsi, rating, gambar_utama, gambar_json, fitur_json, fasilitas_json) VALUES 
('family', 'hotel', 'Family Room', 2200000.00,
'Family Room dirancang khusus untuk keluarga dengan kebutuhan khusus. Dengan 2 kamar tidur terpisah, ruang keluarga yang luas, dan fasilitas anak-anak.', 5.0,
'https://images.unsplash.com/photo-1590490360182-c33d57733427?ixlib=rb-4.0.3&auto=format&fit=crop&w=2074&q=80',
'["https://images.unsplash.com/photo-1590490360182-c33d57733427?ixlib=rb-4.0.3&auto=format&fit=crop&w=2074&q=80", "https://images.unsplash.com/photo-1631049307264-da0ec9d70304?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1566665797739-1674de7a421a?ixlib=rb-4.0.3&auto=format&fit=crop&w=2074&q=80"]',
'[{"icon":"bed","text":"2 Kamar Tidur Terpisah"},{"icon":"couch","text":"Ruang Keluarga Luas"},{"icon":"child","text":"Fasilitas Anak-anak"},{"icon":"kitchen-set","text":"Dapur Mini Lengkap"},{"icon":"gamepad","text":"Play Area untuk Anak"},{"icon":"shield-alt","text":"Safety Features Lengkap"}]',
'{"Fasilitas Kamar": ["2 kamar tidur dengan king/twin beds", "Ruang keluarga dengan sofa bed", "Dapur mini dengan microwave", "Dining area untuk 6 orang", "Extra beds tersedia", "Baby cot (tersedia)"], "Fasilitas Anak": ["Play area dengan mainan", "High chair tersedia", "Baby bath tub", "Child-proof sockets", "Night lights", "Children TV channels"], "Fasilitas Keamanan": ["Smoke detectors", "Fire extinguisher", "First aid kit", "Safe for valuables", "24/7 security", "Emergency call button"], "Fasilitas Tambahan": ["Laundry service", "Groceries delivery", "Babysitting service (opsional)", "Stroller rental", "Child-friendly toiletries", "Family activity planning"]}'
) ON DUPLICATE KEY UPDATE id=id;

-- Executive Room
INSERT INTO kamar (id, tipe, nama, harga, deskripsi, rating, gambar_utama, gambar_json, fitur_json, fasilitas_json) VALUES 
('executive', 'hotel', 'Executive Room', 2800000.00,
'Executive Room dirancang khusus untuk para profesional dan eksekutif bisnis. Dengan ruang kerja yang ergonomis, teknologi terbaru, dan semua fasilitas yang mendukung produktivitas kerja.', 5.0,
'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80',
'["https://images.unsplash.com/photo-1578683010236-d716f9a3f461?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1566665797739-1674de7a421a?ixlib=rb-4.0.3&auto=format&fit=crop&w=2074&q=80", "https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80"]',
'[{"icon":"briefcase","text":"Executive Work Desk"},{"icon":"print","text":"Printer/Fax Machine"},{"icon":"user-tie","text":"Access to Executive Lounge"},{"icon":"newspaper","text":"Daily Business Newspaper"},{"icon":"wifi","text":"High-Speed Business WiFi"},{"icon":"phone","text":"Dedicated Phone Line"}]',
'{"Fasilitas Kerja": ["Executive desk ergonomis", "Ergonomic office chair", "Printer/scanner/fax", "Multiple power outlets", "Task lighting", "Stationery set"], "Fasilitas Teknologi": ["Dual monitor setup (opsional)", "Video conferencing equipment", "High-speed internet 2Gbps", "Mobile office kit", "Wireless presentation system", "Charging station universal"], "Executive Privileges": ["Access to Executive Lounge", "Complimentary breakfast", "Evening cocktails", "Private meeting rooms", "Secretarial services", "Business center access"], "Layanan Bisnis": ["Notary service", "Translation service", "Courier service", "Car rental arrangement", "Airport transfer", "Meeting planning"]}'
) ON DUPLICATE KEY UPDATE id=id;

-- Presidential Suite
INSERT INTO kamar (id, tipe, nama, harga, deskripsi, rating, gambar_utama, gambar_json, fitur_json, fasilitas_json) VALUES 
('presidential', 'hotel', 'Presidential Suite', 5000000.00,
'Presidential Suite adalah pengalaman menginap paling eksklusif. Dengan 3 kamar tidur mewah, ruang rapat pribadi, dan layanan butler 24 jam.', 5.0,
'https://images.unsplash.com/photo-1566665797739-1674de7a421a?ixlib=rb-4.0.3&auto=format&fit=crop&w=2074&q=80',
'["https://images.unsplash.com/photo-1566665797739-1674de7a421a?ixlib=rb-4.0.3&auto=format&fit=crop&w=2074&q=80", "https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1578683010236-d716f9a3f461?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80"]',
'[{"icon":"crown","text":"3 Kamar Tidur Mewah"},{"icon":"users","text":"Private Meeting Room"},{"icon":"wine-bottle","text":"Personal Wine Cellar"},{"icon":"user-tie","text":"24-Hour Butler Service"},{"icon":"film","text":"Private Home Theater"},{"icon":"elevator","text":"Private Elevator Access"}]',
'{"Fasilitas Utama": ["Master bedroom dengan dressing room", "2 guest bedrooms ensuite", "Formal dining room untuk 12 orang", "Grand living room", "Private library/study", "Entertainment lounge"], "Fasilitas Eksklusif": ["Private meeting/conference room", "Personal wine cellar", "Home theater dengan 8 seats", "Grand piano (opsional)", "Art gallery wall", "Private elevator access"], "Kamar Mandi Premium": ["Master bathroom dengan spa", "Steam room dan sauna", "Jacuzzi untuk 4 orang", "His & hers bathrooms", "Bidet elektronik premium", "Designer toiletries"], "Layanan Presidential": ["Dedicated butler team", "Personal chef service", "Chauffeur service", "Security detail", "Concierge VIP", "Private check-in/out"]}'
) ON DUPLICATE KEY UPDATE id=id;

-- Villa Tropical
INSERT INTO kamar (id, tipe, nama, harga, deskripsi, rating, gambar_utama, gambar_json, fitur_json, fasilitas_json) VALUES 
('villa-tropical', 'villa', 'Villa Tropis', 5000000.00,
'Villa Tropis menawarkan pengalaman menginap di tengah alam tropis yang asri. Dengan kolam renang pribadi, taman yang luas, dan desain terbuka.', 5.0,
'https://images.unsplash.com/photo-1613977257363-707ba9348227?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80',
'["https://images.unsplash.com/photo-1613977257363-707ba9348227?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1613977257592-4871e5fcd7c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1580582932707-520aed937b7b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2089&q=80"]',
'[{"icon":"swimming-pool","text":"Private pool 8x4 meter"},{"icon":"tree","text":"Taman tropis pribadi 500m²"},{"icon":"utensils","text":"Dapur lengkap dengan peralatan"},{"icon":"car","text":"Parkir pribadi untuk 2 mobil"},{"icon":"sun","text":"Outdoor lounge area"},{"icon":"fire","text":"BBQ area dengan perlengkapan"}]',
'{"Fasilitas Villa": ["2 kamar tidur dengan ensuite bathroom", "Living room dengan seating area", "Dining area untuk 6 orang", "Dapur lengkap dengan peralatan", "Laundry room dengan mesin cuci", "Storage room untuk barang"], "Area Outdoor": ["Private pool dengan depth 1.2-1.8m", "Sun deck dengan loungers", "Outdoor dining area", "BBQ area dengan grill", "Taman tropis dengan tanaman lokal", "Parkir pribadi tertutup"], "Fasilitas Kamar Tidur": ["King size bed di master bedroom", "Twin beds di second bedroom", "AC di setiap kamar", "Smart TV di setiap kamar", "Safe deposit box", "Working desk dengan lampu"], "Layanan Villa": ["Daily housekeeping", "Gardener service", "Pool maintenance", "24/7 security", "Concierge service", "Airport transfer (opsional)"]}'
) ON DUPLICATE KEY UPDATE id=id;

-- Villa Ocean
INSERT INTO kamar (id, tipe, nama, harga, deskripsi, rating, gambar_utama, gambar_json, fitur_json, fasilitas_json) VALUES 
('villa-ocean', 'villa', 'Villa Pemandangan Laut', 7500000.00,
'Villa eksklusif dengan pemandangan laut langsung yang menakjubkan. Infinity pool yang menyatu dengan horizon, desain arsitektur modern, dan akses pribadi ke pantai.', 5.0,
'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?ixlib=rb-4.0.3&auto=format&fit=crop&w=2080&q=80',
'["https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?ixlib=rb-4.0.3&auto=format&fit=crop&w=2080&q=80", "https://images.unsplash.com/photo-1613977257363-707ba9348227?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1439066615861-d1af74d74000?ixlib=rb-4.0.3&auto=format&fit=crop&w=2074&q=80"]',
'[{"icon":"water","text":"Infinity pool dengan ocean view"},{"icon":"umbrella-beach","text":"Private beach access"},{"icon":"hot-tub","text":"Outdoor Jacuzzi"},{"icon":"sun","text":"Sunset deck terbaik"},{"icon":"user-chef","text":"Private chef service"},{"icon":"spa","text":"In-villa spa treatment"}]',
'{"Fasilitas Utama": ["3 kamar tidur dengan sea view", "Living room dengan panoramic windows", "Open plan kitchen dengan bar", "Dining area untuk 8 orang", "Home theater room", "Wine cellar dengan pilihan"], "Area Outdoor Premium": ["Infinity pool 10x5 meter", "Multiple sun decks", "Outdoor lounge dengan daybeds", "Dining area dengan BBQ", "Direct beach access", "Private garden dengan pathway"], "Fasilitas Mewah": ["Master suite dengan private balcony", "Bathroom dengan ocean view", "Walk-in wardrobe di setiap kamar", "Smart home automation", "Sound system whole villa", "Climate control individu"], "Layanan Eksklusif": ["Dedicated villa manager", "Private chef dan butler", "Daily turndown service", "Concierge 24/7", "Security team", "Transport service"]}'
) ON DUPLICATE KEY UPDATE id=id;

-- Villa Bali
INSERT INTO kamar (id, tipe, nama, harga, deskripsi, rating, gambar_utama, gambar_json, fitur_json, fasilitas_json) VALUES 
('villa-bali', 'villa', 'Villa Bali Style', 6500000.00,
'Villa dengan arsitektur tradisional Bali yang autentik, dikelilingi oleh kolam ikan koi, taman tropis, dan bale-bale untuk bersantai.', 5.0,
'https://images.unsplash.com/photo-1613977257592-4871e5fcd7c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80',
'["https://images.unsplash.com/photo-1613977257592-4871e5fcd7c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1613977257363-707ba9348227?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1580582932707-520aed937b7b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2089&q=80", "https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80"]',
'[{"icon":"infinity","text":"Infinity pool dengan rice field view"},{"icon":"fish","text":"Koi pond dengan ikan warna-warni"},{"icon":"archway","text":"Traditional Balinese architecture"},{"icon":"spa","text":"Open-air bale bengong"},{"icon":"mountain","text":"Panoramic rice terrace views"},{"icon":"tree","text":"Tropical garden dengan bunga"}]',
'{"Fasilitas Arsitektur Bali": ["Traditional alang-alang roof", "Hand-carved wooden doors", "Stone carvings tradisional", "Open living concept", "Natural stone flooring", "Water features tradisional"], "Area Outdoor Bali": ["Infinity pool menghadap sawah", "Traditional bale bengong", "Koi pond dengan bridge", "Meditation garden", "Outdoor shower", "Rice field viewing deck"], "Fasilitas Kamar": ["3 bedroom dengan canopied beds", "Bathroom outdoor style", "Traditional wooden furniture", "Balinese art decor", "Mosquito netting", "Natural ventilation system"], "Pengalaman Bali": ["Traditional welcome ceremony", "Balinese cooking class", "Cultural performances", "Rice field trekking", "Temple visits arrangement", "Local guide services"]}'
) ON DUPLICATE KEY UPDATE id=id;

-- Villa Modern
INSERT INTO kamar (id, tipe, nama, harga, deskripsi, rating, gambar_utama, gambar_json, fitur_json, fasilitas_json) VALUES 
('villa-modern', 'villa', 'Villa Modern Minimalis', 6000000.00,
'Villa dengan desain modern minimalis yang futuristik, dilengkapi dengan teknologi rumah pintar dan sistem audio-visual terintegrasi.', 5.0,
'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?ixlib=rb-4.0.3&id=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80',
'["https://images.unsplash.com/photo-1616594039964-ae9021a400a0?ixlib=rb-4.0.3&id=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1613977257363-707ba9348227?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1580582932707-520aed937b7b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2089&q=80"]',
'[{"icon":"home","text":"Smart Home Automation"},{"icon":"tv","text":"Integrated Home Theater"},{"icon":"music","text":"Whole House Sound System"},{"icon":"couch","text":"Designer Furniture"},{"icon":"lightbulb","text":"Smart Lighting System"},{"icon":"thermometer-half","text":"Climate Control Otomatis"}]',
'{"Fasilitas Teknologi": ["Smart home control via app", "Voice-controlled systems", "Automated lighting scenes", "Climate control per room", "Security system integrated", "Entertainment system whole villa"], "Desain Interior": ["Minimalist architecture", "Floor-to-ceiling windows", "Designer furniture pieces", "Contemporary art collection", "Premium material finishes", "Open plan living spaces"], "Fasilitas Kamar": ["3 bedrooms dengan smart features", "Walk-in closets dengan lighting", "Ensuite bathrooms premium", "Smart mirrors dengan display", "Wireless charging stations", "Blackout curtains otomatis"], "Layanan Teknologi": ["Tech concierge service", "Equipment rental", "IT support 24/7", "Entertainment setup", "Smart home training", "Gadget charging service"]}'
) ON DUPLICATE KEY UPDATE id=id;

-- Villa Mountain
INSERT INTO kamar (id, tipe, nama, harga, deskripsi, rating, gambar_utama, gambar_json, fitur_json, fasilitas_json) VALUES 
('villa-mountain', 'villa', 'Villa Pegunungan', 5500000.00,
'Villa dengan pemandangan pegunungan yang menakjubkan, udara segar khas dataran tinggi, dan suasana tenang.', 5.0,
'https://images.unsplash.com/photo-1580582932707-520aed937b7b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2089&q=80',
'["https://images.unsplash.com/photo-1580582932707-520aed937b7b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2089&q=80", "https://images.unsplash.com/photo-1613977257363-707ba9348227?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1613977257592-4871e5fcd7c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80"]',
'[{"icon":"mountain","text":"Panoramic Mountain Views"},{"icon":"fire","text":"Cozy Fireplace"},{"icon":"hot-tub","text":"Outdoor Hot Tub"},{"icon":"hiking","text":"Private Hiking Trails"},{"icon":"tree","text":"Forest Surroundings"},{"icon":"wind","text":"Fresh Mountain Air"}]',
'{"Fasilitas Pegunungan": ["Perapian batu alam", "Outdoor fire pit", "Heated floors", "Mud room untuk gear", "Telescope untuk stargazing", "Mountain bikes tersedia"], "Area Outdoor": ["Hot tub dengan pemandangan", "Terrace dengan heater", "BBQ & grill area", "Herb garden", "Private hiking path akses", "Hammock area"], "Fasilitas Kamar": ["3 bedrooms dengan mountain view", "Wool blankets & rugs", "Ensuite bathrooms dengan bathtub", "Reading nooks", "Dehumidifiers", "Thermal curtains"], "Pengalaman Alam": ["Guided hiking tours", "Bird watching equipment", "Picnic sets", "Bonfire supplies", "Nature photography guide", "Yoga mats (outdoor)"]}'
) ON DUPLICATE KEY UPDATE id=id;


-- Villa Luxury
INSERT INTO kamar (id, tipe, nama, harga, deskripsi, rating, gambar_utama, gambar_json, fitur_json, fasilitas_json) VALUES 
('villa-luxury', 'villa', 'Villa Luxury Ultimate', 8500000.00,
'Villa termewah dengan segala fasilitas eksklusif termasuk cinema room, wine cellar, lapangan tenis pribadi, spa pribadi, dan staf pribadi lengkap.', 5.0,
'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80',
'["https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1613977257363-707ba9348227?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80", "https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?ixlib=rb-4.0.3&auto=format&fit=crop&w=2080&q=80", "https://images.unsplash.com/photo-1616594039964-ae9021a400a0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80"]',
'[{"icon":"film","text":"Private Cinema Room"},{"icon":"wine-bottle","text":"Temperature-Controlled Wine Cellar"},{"icon":"table-tennis","text":"Private Tennis Court"},{"icon":"spa","text":"In-Villa Spa & Wellness"},{"icon":"users","text":"Full Staff Team"},{"icon":"car","text":"Private Garage for 4 Cars"}]',
'{"Fasilitas Ultra Mewah": ["Private cinema dengan 12 seats", "Wine cellar dengan 500 botol", "Professional gym & spa", "Tennis court (lighted)", "Helipad access (nearby)", "Safe room"], "Area Living": ["Grand salon dengan piano", "Formal dining untuk 16 orang", "Professional kitchen", "Game room dengan billiards", "Library & cigar lounge", "Art collection"], "Fasilitas Kamar": ["4 master suites dengan jacuzzi", "2 guest suites", "Staff quarters terpisah", "Walk-in vaults", "Bulletproof glass (opsional)", "Panic buttons"], "Full Service Team": ["Villa manager", "Executive chef & team", "Butlers (24 jam)", "Housekeeping team", "Security detail (24 jam)", "Chauffeur & luxury cars"]}'
) ON DUPLICATE KEY UPDATE id=id;


-- SQL VIEWS (Layer Keamanan)

-- View Profil (Tanpa Password)
CREATE OR REPLACE VIEW v_profil_pengguna AS
SELECT id, nama_pengguna, email, nama_lengkap, no_hp, peran, dibuat_pada
FROM pengguna;

-- View Riwayat Pesanan (Join Pre-defined)
CREATE OR REPLACE VIEW v_riwayat_pesanan AS
SELECT p.*, k.nama as nama_kamar, k.tipe, k.gambar_utama
FROM pesanan p
JOIN kamar k ON p.id_kamar = k.id;
