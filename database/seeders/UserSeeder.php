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
    }
}

