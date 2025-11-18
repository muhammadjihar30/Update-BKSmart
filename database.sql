-- =============================================
-- DATABASE SISTEM MANAJEMEN KONSELING BK
-- =============================================

-- Tabel Users (untuk autentikasi dan otorisasi)
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('siswa', 'guru_bk', 'admin') NOT NULL,
    phone_number VARCHAR(20),
    is_active BOOLEAN DEFAULT TRUE,
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- Tabel Siswa
CREATE TABLE siswa (
    siswa_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    nis VARCHAR(20) UNIQUE NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    kelas VARCHAR(10) NOT NULL,
    jurusan VARCHAR(50),
    tanggal_lahir DATE,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    alamat TEXT,
    nama_wali VARCHAR(100),
    telepon_wali VARCHAR(20),
    foto_profil VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_nis (nis),
    INDEX idx_kelas (kelas)
);

-- Tabel Guru BK
CREATE TABLE guru_bk (
    guru_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE NOT NULL,
    nip VARCHAR(20) UNIQUE NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    spesialisasi VARCHAR(100),
    tanggal_lahir DATE,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    alamat TEXT,
    foto_profil VARCHAR(255),
    bio TEXT,
    is_available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_nip (nip)
);

-- Tabel Jadwal Tersedia (slot waktu yang dibuka guru BK)
CREATE TABLE jadwal_tersedia (
    jadwal_id INT PRIMARY KEY AUTO_INCREMENT,
    guru_id INT NOT NULL,
    tanggal DATE NOT NULL,
    waktu_mulai TIME NOT NULL,
    waktu_selesai TIME NOT NULL,
    kuota INT DEFAULT 1,
    terisi INT DEFAULT 0,
    lokasi VARCHAR(100),
    tipe_konseling ENUM('individu', 'kelompok', 'online') DEFAULT 'individu',
    catatan TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (guru_id) REFERENCES guru_bk(guru_id) ON DELETE CASCADE,
    INDEX idx_tanggal (tanggal),
    INDEX idx_guru_tanggal (guru_id, tanggal),
    CHECK (waktu_selesai > waktu_mulai),
    CHECK (terisi <= kuota)
);

-- Tabel Booking Konseling
CREATE TABLE booking_konseling (
    booking_id INT PRIMARY KEY AUTO_INCREMENT,
    jadwal_id INT NOT NULL,
    siswa_id INT NOT NULL,
    guru_id INT NOT NULL,
    tanggal_booking DATE NOT NULL,
    waktu_mulai TIME NOT NULL,
    waktu_selesai TIME NOT NULL,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled', 'no_show') DEFAULT 'pending',
    jenis_masalah ENUM('akademik', 'pribadi', 'sosial', 'karir', 'lainnya') NOT NULL,
    deskripsi_masalah TEXT,
    tingkat_prioritas ENUM('rendah', 'sedang', 'tinggi', 'urgent') DEFAULT 'sedang',
    alasan_pembatalan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (jadwal_id) REFERENCES jadwal_tersedia(jadwal_id) ON DELETE CASCADE,
    FOREIGN KEY (siswa_id) REFERENCES siswa(siswa_id) ON DELETE CASCADE,
    FOREIGN KEY (guru_id) REFERENCES guru_bk(guru_id) ON DELETE CASCADE,
    INDEX idx_siswa (siswa_id),
    INDEX idx_guru (guru_id),
    INDEX idx_tanggal (tanggal_booking),
    INDEX idx_status (status)
);

-- Tabel Riwayat Konseling (catatan hasil konseling)
CREATE TABLE riwayat_konseling (
    riwayat_id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT UNIQUE NOT NULL,
    siswa_id INT NOT NULL,
    guru_id INT NOT NULL,
    tanggal_konseling DATETIME NOT NULL,
    durasi_menit INT,
    diagnosa TEXT,
    intervensi TEXT NOT NULL,
    hasil_konseling TEXT,
    rekomendasi TEXT,
    tindak_lanjut TEXT,
    perlu_rujukan BOOLEAN DEFAULT FALSE,
    rujukan_ke VARCHAR(100),
    tingkat_keberhasilan ENUM('1', '2', '3', '4', '5'),
    catatan_rahasia TEXT,
    lampiran VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES booking_konseling(booking_id) ON DELETE CASCADE,
    FOREIGN KEY (siswa_id) REFERENCES siswa(siswa_id) ON DELETE CASCADE,
    FOREIGN KEY (guru_id) REFERENCES guru_bk(guru_id) ON DELETE CASCADE,
    INDEX idx_siswa (siswa_id),
    INDEX idx_tanggal (tanggal_konseling)
);

-- Tabel Notifikasi/Pengingat
CREATE TABLE notifikasi (
    notifikasi_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    booking_id INT,
    tipe ENUM('reminder', 'confirmation', 'cancellation', 'update', 'system') NOT NULL,
    judul VARCHAR(200) NOT NULL,
    pesan TEXT NOT NULL,
    channel ENUM('email', 'whatsapp', 'in_app') NOT NULL,
    status_kirim ENUM('pending', 'sent', 'failed') DEFAULT 'pending',
    waktu_kirim DATETIME,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (booking_id) REFERENCES booking_konseling(booking_id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_status (status_kirim),
    INDEX idx_is_read (is_read)
);

-- Tabel Log Notifikasi (untuk tracking pengiriman)
CREATE TABLE log_notifikasi (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    notifikasi_id INT NOT NULL,
    attempt_number INT DEFAULT 1,
    status ENUM('success', 'failed') NOT NULL,
    error_message TEXT,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (notifikasi_id) REFERENCES notifikasi(notifikasi_id) ON DELETE CASCADE,
    INDEX idx_notifikasi (notifikasi_id)
);

-- Tabel Kategori Masalah (untuk klasifikasi masalah konseling)
CREATE TABLE kategori_masalah (
    kategori_id INT PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    parent_id INT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES kategori_masalah(kategori_id) ON DELETE SET NULL
);

-- Tabel Assessment (untuk penilaian kondisi siswa)
CREATE TABLE assessment (
    assessment_id INT PRIMARY KEY AUTO_INCREMENT,
    siswa_id INT NOT NULL,
    guru_id INT NOT NULL,
    riwayat_id INT,
    jenis_assessment VARCHAR(100) NOT NULL,
    hasil_skor DECIMAL(5,2),
    interpretasi TEXT,
    tanggal_assessment DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES siswa(siswa_id) ON DELETE CASCADE,
    FOREIGN KEY (guru_id) REFERENCES guru_bk(guru_id) ON DELETE CASCADE,
    FOREIGN KEY (riwayat_id) REFERENCES riwayat_konseling(riwayat_id) ON DELETE SET NULL,
    INDEX idx_siswa (siswa_id)
);

-- Tabel Setting Sistem
CREATE TABLE system_settings (
    setting_id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT NOT NULL,
    setting_type ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Audit Log (untuk keamanan dan tracking)
CREATE TABLE audit_log (
    log_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50) NOT NULL,
    record_id INT,
    old_value TEXT,
    new_value TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_table (table_name),
    INDEX idx_created (created_at)
);

-- =============================================
-- VIEWS (untuk kemudahan query)
-- =============================================

-- View Jadwal Konseling Lengkap
CREATE VIEW v_jadwal_lengkap AS
SELECT 
    j.jadwal_id,
    j.tanggal,
    j.waktu_mulai,
    j.waktu_selesai,
    j.kuota,
    j.terisi,
    j.lokasi,
    j.tipe_konseling,
    g.guru_id,
    g.nama_lengkap AS nama_guru,
    g.spesialisasi,
    j.is_active
FROM jadwal_tersedia j
JOIN guru_bk g ON j.guru_id = g.guru_id;

-- View Booking dengan Detail
CREATE VIEW v_booking_detail AS
SELECT 
    b.booking_id,
    b.tanggal_booking,
    b.waktu_mulai,
    b.waktu_selesai,
    b.status,
    b.jenis_masalah,
    b.tingkat_prioritas,
    s.siswa_id,
    s.nama_lengkap AS nama_siswa,
    s.kelas,
    s.nis,
    g.guru_id,
    g.nama_lengkap AS nama_guru,
    g.spesialisasi,
    b.created_at
FROM booking_konseling b
JOIN siswa s ON b.siswa_id = s.siswa_id
JOIN guru_bk g ON b.guru_id = g.guru_id;

-- View Riwayat Lengkap
CREATE VIEW v_riwayat_lengkap AS
SELECT 
    r.riwayat_id,
    r.tanggal_konseling,
    r.durasi_menit,
    r.hasil_konseling,
    r.tingkat_keberhasilan,
    s.siswa_id,
    s.nama_lengkap AS nama_siswa,
    s.kelas,
    g.guru_id,
    g.nama_lengkap AS nama_guru,
    b.jenis_masalah,
    r.perlu_rujukan
FROM riwayat_konseling r
JOIN siswa s ON r.siswa_id = s.siswa_id
JOIN guru_bk g ON r.guru_id = g.guru_id
JOIN booking_konseling b ON r.booking_id = b.booking_id;

-- =============================================
-- STORED PROCEDURES
-- =============================================

-- Procedure untuk membuat booking
DELIMITER //
CREATE PROCEDURE sp_create_booking(
    IN p_jadwal_id INT,
    IN p_siswa_id INT,
    IN p_jenis_masalah VARCHAR(50),
    IN p_deskripsi TEXT,
    IN p_prioritas VARCHAR(20)
)
BEGIN
    DECLARE v_guru_id INT;
    DECLARE v_tanggal DATE;
    DECLARE v_waktu_mulai TIME;
    DECLARE v_waktu_selesai TIME;
    DECLARE v_terisi INT;
    DECLARE v_kuota INT;
    
    -- Ambil data jadwal
    SELECT guru_id, tanggal, waktu_mulai, waktu_selesai, terisi, kuota
    INTO v_guru_id, v_tanggal, v_waktu_mulai, v_waktu_selesai, v_terisi, v_kuota
    FROM jadwal_tersedia
    WHERE jadwal_id = p_jadwal_id AND is_active = TRUE;
    
    -- Cek ketersediaan
    IF v_terisi >= v_kuota THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Jadwal sudah penuh';
    END IF;
    
    -- Insert booking
    INSERT INTO booking_konseling (
        jadwal_id, siswa_id, guru_id, tanggal_booking,
        waktu_mulai, waktu_selesai, jenis_masalah,
        deskripsi_masalah, tingkat_prioritas
    ) VALUES (
        p_jadwal_id, p_siswa_id, v_guru_id, v_tanggal,
        v_waktu_mulai, v_waktu_selesai, p_jenis_masalah,
        p_deskripsi, p_prioritas
    );
    
    -- Update jumlah terisi
    UPDATE jadwal_tersedia 
    SET terisi = terisi + 1 
    WHERE jadwal_id = p_jadwal_id;
END //
DELIMITER ;

-- =============================================
-- TRIGGERS
-- =============================================

-- Trigger untuk notifikasi setelah booking
DELIMITER //
CREATE TRIGGER trg_after_booking_insert
AFTER INSERT ON booking_konseling
FOR EACH ROW
BEGIN
    DECLARE v_user_id INT;
    
    -- Ambil user_id siswa
    SELECT user_id INTO v_user_id
    FROM siswa WHERE siswa_id = NEW.siswa_id;
    
    -- Buat notifikasi konfirmasi
    INSERT INTO notifikasi (user_id, booking_id, tipe, judul, pesan, channel)
    VALUES (
        v_user_id,
        NEW.booking_id,
        'confirmation',
        'Booking Konseling Berhasil',
        CONCAT('Booking konseling Anda telah dikonfirmasi untuk tanggal ', 
               DATE_FORMAT(NEW.tanggal_booking, '%d/%m/%Y'), 
               ' pukul ', TIME_FORMAT(NEW.waktu_mulai, '%H:%i')),
        'email'
    );
END //
DELIMITER ;

-- Trigger untuk audit log
DELIMITER //
CREATE TRIGGER trg_riwayat_konseling_audit
AFTER INSERT ON riwayat_konseling
FOR EACH ROW
BEGIN
    DECLARE v_user_id INT;
    
    SELECT user_id INTO v_user_id
    FROM guru_bk WHERE guru_id = NEW.guru_id;
    
    INSERT INTO audit_log (user_id, action, table_name, record_id, new_value)
    VALUES (v_user_id, 'INSERT', 'riwayat_konseling', NEW.riwayat_id, 
            CONCAT('Riwayat konseling dibuat untuk siswa_id: ', NEW.siswa_id));
END //
DELIMITER ;

-- =============================================
-- INDEXES untuk Optimasi Performance
-- =============================================

-- Index komposit untuk pencarian
CREATE INDEX idx_booking_tanggal_status ON booking_konseling(tanggal_booking, status);
CREATE INDEX idx_jadwal_guru_tanggal ON jadwal_tersedia(guru_id, tanggal, is_active);
CREATE INDEX idx_notif_user_read ON notifikasi(user_id, is_read);

-- =============================================
-- SAMPLE DATA untuk Testing
-- =============================================

-- Insert default system settings
INSERT INTO system_settings (setting_key, setting_value, setting_type, description) VALUES
('booking_advance_days', '7', 'number', 'Jumlah hari maksimal booking di depan'),
('reminder_hours_before', '24', 'number', 'Jam sebelum konseling untuk reminder'),
('max_booking_per_student', '3', 'number', 'Maksimal booking aktif per siswa'),
('session_duration_minutes', '45', 'number', 'Durasi default sesi konseling'),
('whatsapp_api_key', '', 'string', 'API Key untuk WhatsApp notification');

-- Insert kategori masalah default
INSERT INTO kategori_masalah (nama_kategori, deskripsi) VALUES
('Akademik', 'Masalah terkait pembelajaran dan prestasi'),
('Pribadi', 'Masalah personal dan emosional'),
('Sosial', 'Masalah hubungan dengan teman/lingkungan'),
('Karir', 'Konsultasi tentang pilihan karir dan masa depan'),
('Keluarga', 'Masalah terkait hubungan keluarga');