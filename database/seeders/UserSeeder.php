<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Siswa;
use App\Models\GuruBk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        User::create([
            'username' => 'admin',
            'email' => 'admin@bk.sch.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone_number' => '081234567890',
            'is_active' => true,
        ]);

        // Guru BK 1
        $guru1User = User::create([
            'username' => 'guru1',
            'email' => 'guru1@bk.sch.id',
            'password' => Hash::make('guru123'),
            'role' => 'guru_bk',
            'phone_number' => '081234567891',
            'is_active' => true,
        ]);

        GuruBk::create([
            'user_id' => $guru1User->user_id,
            'nip' => '198501012010011001',
            'nama_lengkap' => 'Dr. Ahmad Setiawan, S.Pd., M.Pd',
            'spesialisasi' => 'Konseling Akademik & Karir',
            'tanggal_lahir' => '1985-01-01',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Pendidikan No. 123, Jakarta',
            'bio' => 'Guru BK berpengalaman 15 tahun dalam bidang konseling akademik dan karir',
            'is_available' => true,
        ]);

        // Guru BK 2
        $guru2User = User::create([
            'username' => 'guru2',
            'email' => 'guru2@bk.sch.id',
            'password' => Hash::make('guru123'),
            'role' => 'guru_bk',
            'phone_number' => '081234567892',
            'is_active' => true,
        ]);

        GuruBk::create([
            'user_id' => $guru2User->user_id,
            'nip' => '199002022015022001',
            'nama_lengkap' => 'Siti Nurhaliza, S.Psi., M.Psi',
            'spesialisasi' => 'Konseling Pribadi & Sosial',
            'tanggal_lahir' => '1990-02-02',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Harmoni No. 456, Jakarta',
            'bio' => 'Psikolog pendidikan dengan fokus pada konseling pribadi dan pengembangan sosial',
            'is_available' => true,
        ]);

        // Siswa 1
        $siswa1User = User::create([
            'username' => 'siswa1',
            'email' => 'siswa1@bk.sch.id',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'phone_number' => '081234567893',
            'is_active' => true,
        ]);

        Siswa::create([
            'user_id' => $siswa1User->user_id,
            'nis' => '2021001',
            'nama_lengkap' => 'Budi Santoso',
            'kelas' => 'XII',
            'jurusan' => 'IPA',
            'tanggal_lahir' => '2005-03-15',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Merdeka No. 789, Jakarta',
            'nama_wali' => 'Santoso Wijaya',
            'telepon_wali' => '081234567894',
        ]);

        // Siswa 2
        $siswa2User = User::create([
            'username' => 'siswa2',
            'email' => 'siswa2@bk.sch.id',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'phone_number' => '081234567895',
            'is_active' => true,
        ]);

        Siswa::create([
            'user_id' => $siswa2User->user_id,
            'nis' => '2021002',
            'nama_lengkap' => 'Rina Amelia',
            'kelas' => 'XI',
            'jurusan' => 'IPS',
            'tanggal_lahir' => '2006-05-20',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Harapan No. 321, Jakarta',
            'nama_wali' => 'Amelia Putri',
            'telepon_wali' => '081234567896',
        ]);

        // Siswa 3
        $siswa3User = User::create([
            'username' => 'siswa3',
            'email' => 'siswa3@bk.sch.id',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'phone_number' => '081234567897',
            'is_active' => true,
        ]);

        Siswa::create([
            'user_id' => $siswa3User->user_id,
            'nis' => '2022001',
            'nama_lengkap' => 'Dimas Pratama',
            'kelas' => 'X',
            'jurusan' => 'IPA',
            'tanggal_lahir' => '2007-08-10',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Suka Maju No. 555, Jakarta',
            'nama_wali' => 'Pratama Kusuma',
            'telepon_wali' => '081234567898',
        ]);

        // Siswa 4
        $siswa4User = User::create([
            'username' => 'siswa4',
            'email' => 'siswa4@bk.sch.id',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'phone_number' => '081234567899',
            'is_active' => true,
        ]);

        Siswa::create([
            'user_id' => $siswa4User->user_id,
            'nis' => '2022002',
            'nama_lengkap' => 'Dewi Lestari',
            'kelas' => 'X',
            'jurusan' => 'IPS',
            'tanggal_lahir' => '2007-11-25',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Sejahtera No. 888, Jakarta',
            'nama_wali' => 'Lestari Indah',
            'telepon_wali' => '081234567900',
        ]);

        // Guru BK 3
        $guru3User = User::create([
            'username' => 'guru3',
            'email' => 'guru3@bk.sch.id',
            'password' => Hash::make('guru123'),
            'role' => 'guru_bk',
            'phone_number' => '081234567901',
            'is_active' => true,
        ]);

        GuruBk::create([
            'user_id' => $guru3User->user_id,
            'nip' => '198803152012031002',
            'nama_lengkap' => 'Bambang Wijaya, S.Pd., M.Psi',
            'spesialisasi' => 'Konseling Keluarga & Remaja',
            'tanggal_lahir' => '1988-03-15',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Cendrawasih No. 234, Jakarta',
            'bio' => 'Spesialis konseling keluarga dan masalah remaja dengan pengalaman 12 tahun',
            'is_available' => true,
        ]);

        // Guru BK 4
        $guru4User = User::create([
            'username' => 'guru4',
            'email' => 'guru4@bk.sch.id',
            'password' => Hash::make('guru123'),
            'role' => 'guru_bk',
            'phone_number' => '081234567902',
            'is_active' => true,
        ]);

        GuruBk::create([
            'user_id' => $guru4User->user_id,
            'nip' => '199105201018032001',
            'nama_lengkap' => 'Ratna Sari, S.Psi., M.Pd',
            'spesialisasi' => 'Konseling Perkembangan & Belajar',
            'tanggal_lahir' => '1991-05-20',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Melati No. 567, Jakarta',
            'bio' => 'Ahli dalam konseling perkembangan siswa dan strategi belajar efektif',
            'is_available' => true,
        ]);

        // Guru BK 5
        $guru5User = User::create([
            'username' => 'guru5',
            'email' => 'guru5@bk.sch.id',
            'password' => Hash::make('guru123'),
            'role' => 'guru_bk',
            'phone_number' => '081234567903',
            'is_active' => true,
        ]);

        GuruBk::create([
            'user_id' => $guru5User->user_id,
            'nip' => '198712101014031003',
            'nama_lengkap' => 'Dedi Kurniawan, S.Pd., M.Psi',
            'spesialisasi' => 'Konseling Karir & Bimbingan Pilihan Jurusan',
            'tanggal_lahir' => '1987-12-10',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Raya Pendidikan No. 890, Jakarta',
            'bio' => 'Pakar konseling karir dan bimbingan pemilihan jurusan untuk siswa',
            'is_available' => true,
        ]);

        // Siswa 5
        $siswa5User = User::create([
            'username' => 'siswa5',
            'email' => 'siswa5@bk.sch.id',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'phone_number' => '081234567904',
            'is_active' => true,
        ]);

        Siswa::create([
            'user_id' => $siswa5User->user_id,
            'nis' => '2022003',
            'nama_lengkap' => 'Andi Wijaya',
            'kelas' => 'XI',
            'jurusan' => 'IPA',
            'tanggal_lahir' => '2006-01-15',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Cempaka No. 111, Jakarta',
            'nama_wali' => 'Wijaya Santoso',
            'telepon_wali' => '081234567905',
        ]);

        // Siswa 6
        $siswa6User = User::create([
            'username' => 'siswa6',
            'email' => 'siswa6@bk.sch.id',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'phone_number' => '081234567906',
            'is_active' => true,
        ]);

        Siswa::create([
            'user_id' => $siswa6User->user_id,
            'nis' => '2022004',
            'nama_lengkap' => 'Sari Indah',
            'kelas' => 'XI',
            'jurusan' => 'IPS',
            'tanggal_lahir' => '2006-04-22',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Mawar No. 222, Jakarta',
            'nama_wali' => 'Indah Sari',
            'telepon_wali' => '081234567907',
        ]);

        // Siswa 7
        $siswa7User = User::create([
            'username' => 'siswa7',
            'email' => 'siswa7@bk.sch.id',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'phone_number' => '081234567908',
            'is_active' => true,
        ]);

        Siswa::create([
            'user_id' => $siswa7User->user_id,
            'nis' => '2022005',
            'nama_lengkap' => 'Rizki Pratama',
            'kelas' => 'XII',
            'jurusan' => 'IPA',
            'tanggal_lahir' => '2005-07-30',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Kenanga No. 333, Jakarta',
            'nama_wali' => 'Pratama Rizki',
            'telepon_wali' => '081234567909',
        ]);

        // Siswa 8
        $siswa8User = User::create([
            'username' => 'siswa8',
            'email' => 'siswa8@bk.sch.id',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'phone_number' => '081234567910',
            'is_active' => true,
        ]);

        Siswa::create([
            'user_id' => $siswa8User->user_id,
            'nis' => '2022006',
            'nama_lengkap' => 'Putri Ayu',
            'kelas' => 'XII',
            'jurusan' => 'IPS',
            'tanggal_lahir' => '2005-10-12',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Anggrek No. 444, Jakarta',
            'nama_wali' => 'Ayu Putri',
            'telepon_wali' => '081234567911',
        ]);

        // Siswa 9
        $siswa9User = User::create([
            'username' => 'siswa9',
            'email' => 'siswa9@bk.sch.id',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'phone_number' => '081234567912',
            'is_active' => true,
        ]);

        Siswa::create([
            'user_id' => $siswa9User->user_id,
            'nis' => '2022007',
            'nama_lengkap' => 'Fajar Nugroho',
            'kelas' => 'X',
            'jurusan' => 'IPA',
            'tanggal_lahir' => '2007-02-18',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Dahlia No. 555, Jakarta',
            'nama_wali' => 'Nugroho Fajar',
            'telepon_wali' => '081234567913',
        ]);

        // Siswa 10
        $siswa10User = User::create([
            'username' => 'siswa10',
            'email' => 'siswa10@bk.sch.id',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'phone_number' => '081234567914',
            'is_active' => true,
        ]);

        Siswa::create([
            'user_id' => $siswa10User->user_id,
            'nis' => '2022008',
            'nama_lengkap' => 'Maya Sari',
            'kelas' => 'X',
            'jurusan' => 'IPS',
            'tanggal_lahir' => '2007-06-05',
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Flamboyan No. 666, Jakarta',
            'nama_wali' => 'Sari Maya',
            'telepon_wali' => '081234567915',
        ]);
    }
}

