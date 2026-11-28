<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\MemberApplication;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@apexfit.test'],
            [
                'name' => 'Raka Pratama (Admin)',
                'phone' => '081234567890',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_ADMIN,
                'account_status' => User::ACCOUNT_APPROVED,
                'status_token' => Str::random(32),
                'verified_at' => now(),
            ]
        );

        // 1. Calon member yang baru daftar akun (menunggu persetujuan akun)
        User::updateOrCreate(
            ['email' => 'sinta.pending@apexfit.test'],
            [
                'name' => 'Sinta Maharani',
                'phone' => '081298765432',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_MEMBER,
                'account_status' => User::ACCOUNT_PENDING,
                'status_token' => 'demo-token-sinta-pending-01',
            ]
        );

        // 2. Calon member yang akunnya disetujui & siap mengajukan pendaftaran member
        User::updateOrCreate(
            ['email' => 'budi.member@apexfit.test'],
            [
                'name' => 'Budi Santoso',
                'phone' => '081345678901',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_MEMBER,
                'account_status' => User::ACCOUNT_APPROVED,
                'status_token' => 'demo-token-budi-approved-02',
                'verified_at' => now()->subDays(2),
                'verified_by' => $admin->id,
            ]
        );

        // 3. Calon member yang keanggotaannya sudah aktif
        $activeUser = User::updateOrCreate(
            ['email' => 'nadia.aktif@apexfit.test'],
            [
                'name' => 'Nadia Kusuma',
                'phone' => '081567890123',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_MEMBER,
                'account_status' => User::ACCOUNT_APPROVED,
                'status_token' => 'demo-token-nadia-active-03',
                'verified_at' => now()->subDays(5),
                'verified_by' => $admin->id,
            ]
        );

        $activeApplication = MemberApplication::updateOrCreate(
            ['user_id' => $activeUser->id],
            [
                'package_name' => 'Triwulan',
                'package_price' => 675000,
                'phone' => '081567890123',
                'birth_date' => '1999-05-14',
                'address' => 'Jl. Sudirman No. 45, Palembang',
                'emergency_contact' => 'Ibu Dewi - 081277788899',
                'fitness_goal' => 'Meningkatkan massa otot dan kebugaran kardiovaskular',
                'status' => MemberApplication::STATUS_APPROVED,
                'membership_status' => MemberApplication::MEMBERSHIP_ACTIVE,
                'membership_started_at' => now()->subDays(3),
                'membership_expires_at' => now()->addMonths(3)->subDays(3),
                'reviewed_at' => now()->subDays(4),
                'reviewed_by' => $admin->id,
            ]
        );

        Payment::updateOrCreate(
            ['member_application_id' => $activeApplication->id],
            [
                'user_id' => $activeUser->id,
                'amount' => 675000,
                'payment_method' => 'Transfer BCA',
                'payment_date' => now()->subDays(3)->toDateString(),
                'sender_name' => 'Nadia Kusuma',
                'proof_path' => 'demo/bukti-bayar-nadia.svg',
                'notes' => 'Transfer paket Triwulan atas nama Nadia Kusuma.',
                'status' => Payment::STATUS_APPROVED,
                'reviewed_at' => now()->subDays(3),
                'reviewed_by' => $admin->id,
            ]
        );

        // Pengumuman demo
        Announcement::updateOrCreate(
            ['title' => 'Jadwal Kelas HIIT & Mobility Minggu Ini'],
            [
                'user_id' => $admin->id,
                'category' => 'Jadwal Kelas',
                'content' => "Kelas HIIT bersama Coach Dimas berlangsung setiap Selasa & Kamis pukul 18.30 WIB di Functional Turf Zone. Harap membawa handuk pribadi dan botol minum.",
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ]
        );

        Announcement::updateOrCreate(
            ['title' => 'Pemeliharaan Area Kardio Lantai 2'],
            [
                'user_id' => $admin->id,
                'category' => 'Pemeliharaan',
                'content' => "Pada hari Minggu pukul 06.00–09.00 WIB dilakukan kalibrasi rutin treadmill baris A. Area beban bebas dan sepeda statis tetap beroperasi normal.",
                'is_published' => true,
                'published_at' => now()->subDay(),
            ]
        );

        Announcement::updateOrCreate(
            ['title' => 'Panduan Verifikasi Pembayaran Member Baru'],
            [
                'user_id' => $admin->id,
                'category' => 'Umum',
                'content' => "Pastikan nominal transfer sesuai dengan paket yang dipilih dan unggah bukti transfer yang terbaca jelas agar tim admin dapat mengaktifkan keanggotaan dalam 1x24 jam.",
                'is_published' => true,
                'published_at' => now(),
            ]
        );
    }
}
