# 📋 Panduan Instalasi Aplikasi BK Konseling

Panduan lengkap instalasi dan konfigurasi aplikasi BK Konseling berbasis Laravel.

## 📦 Persyaratan Sistem

Pastikan sistem Anda memenuhi persyaratan berikut:

- **PHP**: >= 8.1
- **Composer**: versi terbaru
- **MySQL**: >= 5.7 atau MariaDB >= 10.3
- **Web Server**: Apache (XAMPP) atau Nginx
- **Node.js & NPM**: (opsional, untuk kompilasi assets)

## 🚀 Langkah Instalasi

### 1. Persiapan Environment

```bash
# Pastikan Anda berada di direktori project
cd c:\xampp8.1\htdocs\bk
```

### 2. Install Dependencies

```bash
# Install PHP dependencies menggunakan Composer
composer install

# Install Node dependencies (opsional)
npm install
```

### 3. Konfigurasi Environment

```bash
# Copy file .env.example menjadi .env
copy .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bk_konseling
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Buat Database

Buka phpMyAdmin atau MySQL client, lalu buat database baru:

```sql
CREATE DATABASE bk_konseling CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Jalankan Migrasi dan Seeder

```bash
# Jalankan migrasi database
php artisan migrate

# Jalankan seeder untuk data awal
php artisan db:seed
```

**Alternatif:** Jika ingin menggunakan database.sql yang sudah ada:

```bash
# Import database menggunakan MySQL client
mysql -u root -p bk_konseling < database.sql
```

### 7. Konfigurasi Storage (Opsional)

```bash
# Link storage folder
php artisan storage:link
```

### 8. Kompilasi Assets (Opsional)

```bash
# Development
npm run dev

# Production
npm run build
```

### 9. Jalankan Aplikasi

```bash
# Jalankan development server
php artisan serve
```

Aplikasi akan berjalan di: **http://localhost:8000**

Atau jika menggunakan XAMPP, akses melalui: **http://localhost/bk**

## 👥 Default Login Credentials

### Admin
- **Email**: admin@bk.sch.id
- **Password**: admin123

### Guru BK 1
- **Email**: guru1@bk.sch.id
- **Password**: guru123
- **Spesialisasi**: Konseling Akademik & Karir

### Guru BK 2
- **Email**: guru2@bk.sch.id
- **Password**: guru123
- **Spesialisasi**: Konseling Pribadi & Sosial

### Siswa 1
- **Email**: siswa1@bk.sch.id
- **Password**: siswa123
- **NIS**: 2021001
- **Nama**: Budi Santoso

### Siswa 2
- **Email**: siswa2@bk.sch.id
- **Password**: siswa123
- **NIS**: 2021002
- **Nama**: Rina Amelia

## ⚙️ Konfigurasi Tambahan

### Email Notification

Edit `.env` untuk konfigurasi email:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@bkkonseling.com
MAIL_FROM_NAME="${APP_NAME}"
```

### WhatsApp Notification (Opsional)

Untuk mengaktifkan notifikasi WhatsApp, daftar ke WhatsApp Business API provider (contoh: Fonnte, Wablas, dll), lalu konfigurasi:

```env
WHATSAPP_API_URL=https://api.whatsapp-provider.com/send
WHATSAPP_API_KEY=your_api_key_here
WHATSAPP_SENDER_NUMBER=628123456789
```

### Timezone

Aplikasi menggunakan timezone Asia/Jakarta. Jika perlu mengubah, edit `config/app.php`:

```php
'timezone' => 'Asia/Jakarta',
'locale' => 'id',
```

## 🔧 Troubleshooting

### Error: "Class 'PDO' not found"
Pastikan extension PHP PDO dan pdo_mysql sudah diaktifkan di `php.ini`:
```ini
extension=pdo_mysql
extension=mysqli
```

### Error: "Permission denied"
Berikan permission write ke folder storage dan bootstrap/cache:
```bash
chmod -R 775 storage bootstrap/cache
```

### Database Migration Error
Hapus dan buat ulang database, lalu jalankan migrasi lagi:
```bash
php artisan migrate:fresh --seed
```

### Port 8000 sudah digunakan
Jalankan dengan port berbeda:
```bash
php artisan serve --port=8080
```

## 📱 Fitur Utama yang Tersedia

✅ **Jadwal Konseling** - Sistem kalender digital  
✅ **Booking Konseling** - Pemilihan slot waktu  
✅ **Notifikasi Otomatis** - Email dan WhatsApp  
✅ **Manajemen Guru BK** - Dashboard dan pengaturan jadwal  
✅ **Riwayat Konseling** - Pencatatan dan tracking  
✅ **Role-based Access** - Siswa, Guru BK, Admin  
✅ **Responsive Design** - Desktop, tablet, dan mobile  

## 🔐 Keamanan

- Password di-hash dengan bcrypt
- CSRF Protection aktif
- XSS Prevention
- SQL Injection Protection
- Role-based Access Control
- Audit Log untuk tracking aktivitas

## 📚 Dokumentasi API (Coming Soon)

API documentation akan tersedia di `/api/documentation` setelah instalasi.

## 🆘 Bantuan dan Dukungan

Jika mengalami kesulitan:

1. Periksa log error di `storage/logs/laravel.log`
2. Pastikan semua dependencies terinstall dengan benar
3. Periksa konfigurasi database di `.env`
4. Pastikan PHP dan MySQL service berjalan

## 📞 Kontak

Untuk pertanyaan lebih lanjut:
- Email: support@bkkonseling.com
- Website: www.bkkonseling.com

---

**Selamat menggunakan Aplikasi BK Konseling!** 🎉

Dikembangkan dengan ❤️ untuk meningkatkan layanan konseling di sekolah.

