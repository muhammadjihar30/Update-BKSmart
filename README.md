# Aplikasi Konseling Guru BK

Sistem Manajemen Konseling Sekolah berbasis web menggunakan Laravel yang memfasilitasi siswa untuk melakukan konseling dengan Guru BK (Bimbingan Konseling).

## Fitur Utama

### 1. 📅 Jadwal Konseling
- Sistem kalender digital interaktif
- Siswa dapat memilih slot waktu yang tersedia
- Filter berdasarkan guru BK dan jenis konseling
- Tampilan responsif untuk desktop dan mobile

### 2. 🔔 Pengingat Konseling
- Notifikasi otomatis melalui email
- Notifikasi WhatsApp (opsional)
- Pengingat 24 jam sebelum konseling
- Notifikasi konfirmasi booking

### 3. 🔒 Privasi Siswa
- Sistem login pribadi (autentikasi)
- Enkripsi data sensitif
- Akses data konseling hanya untuk siswa dan guru BK terkait
- Role-based access control

### 4. 👨‍🏫 Manajemen Guru BK
- Dashboard khusus untuk guru BK
- Pengaturan jadwal ketersediaan
- Daftar siswa yang booking
- Pencatatan hasil konseling
- Riwayat konseling siswa

### 5. 📋 Riwayat Konseling
- Penyimpanan catatan konseling di database
- Tracking perkembangan siswa
- Assessment dan evaluasi
- Grafik dan statistik

### 6. 📱 Akses Fleksibel
- Responsive design (Bootstrap 5)
- Kompatibel dengan desktop, tablet, dan smartphone
- Progressive Web App ready

## Teknologi

- **Framework**: Laravel 10.x
- **Database**: MySQL
- **Frontend**: Bootstrap 5, jQuery, FullCalendar
- **Authentication**: Laravel Sanctum
- **Notifications**: Laravel Mail, WhatsApp API

## Instalasi

### Persyaratan
- PHP >= 8.1
- Composer
- MySQL >= 5.7
- Node.js & NPM (untuk asset compilation)

### Langkah Instalasi

1. **Clone atau extract project**
```bash
cd c:\xampp8.1\htdocs\bk
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Setup environment**
```bash
copy .env.example .env
php artisan key:generate
```

4. **Konfigurasi database di file .env**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bk_konseling
DB_USERNAME=root
DB_PASSWORD=
```

5. **Import database**
```bash
mysql -u root -p bk_konseling < database.sql
```

Atau jalankan migrations:
```bash
php artisan migrate --seed
```

6. **Compile assets**
```bash
npm run dev
```

7. **Jalankan server**
```bash
php artisan serve
```

Aplikasi akan berjalan di: http://localhost:8000

## Default Login

### Admin
- Email: admin@bk.sch.id
- Password: admin123

### Guru BK
- Email: guru1@bk.sch.id
- Password: guru123

### Siswa
- Email: siswa1@bk.sch.id
- Password: siswa123

## Struktur Database

Database terdiri dari beberapa tabel utama:
- `users` - Autentikasi dan otorisasi
- `siswa` - Data siswa
- `guru_bk` - Data guru BK
- `jadwal_tersedia` - Slot waktu yang dibuka guru BK
- `booking_konseling` - Booking konseling siswa
- `riwayat_konseling` - Catatan hasil konseling
- `notifikasi` - Sistem notifikasi
- `kategori_masalah` - Klasifikasi masalah
- `assessment` - Penilaian kondisi siswa
- `audit_log` - Log aktivitas untuk keamanan

## Penggunaan

### Sebagai Siswa:
1. Login ke sistem
2. Lihat kalender jadwal tersedia
3. Pilih slot waktu yang sesuai
4. Isi form booking (jenis masalah, deskripsi)
5. Tunggu konfirmasi
6. Terima notifikasi pengingat
7. Hadiri konseling
8. Lihat riwayat konseling

### Sebagai Guru BK:
1. Login ke dashboard guru BK
2. Atur jadwal ketersediaan
3. Lihat daftar booking siswa
4. Konfirmasi atau reschedule booking
5. Lakukan konseling
6. Catat hasil konseling
7. Monitor perkembangan siswa
8. Generate laporan

## Konfigurasi WhatsApp Notification

Untuk mengaktifkan notifikasi WhatsApp:

1. Daftar ke WhatsApp Business API provider
2. Dapatkan API Key
3. Update `.env`:
```
WHATSAPP_API_URL=https://api.whatsapp-provider.com
WHATSAPP_API_KEY=your_api_key
WHATSAPP_SENDER_NUMBER=628123456789
```

## Keamanan

- Password di-hash menggunakan bcrypt
- CSRF protection
- XSS protection
- SQL injection prevention
- Role-based access control
- Audit log untuk tracking aktivitas

## Maintenance

### Backup Database
```bash
php artisan backup:database
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Update Dependencies
```bash
composer update
npm update
```

## Support

Untuk pertanyaan dan dukungan, hubungi:
- Email: support@bkkonseling.com
- Website: www.bkkonseling.com

## License

MIT License

---

Dikembangkan dengan ❤️ untuk meningkatkan layanan konseling di sekolah

