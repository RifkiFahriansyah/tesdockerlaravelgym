<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\MemberApplication;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GymMembershipFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_home_page_displays_multimedia_and_register_cta(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Daftar Akun');
        $response->assertSee('images/gym-hero.jpg');
        $response->assertSee('images/gym-facility.jpg');
        $response->assertSee('videos/gym-tour.mp4');
    }

    public function test_full_end_to_end_registration_to_active_membership_flow(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'account_status' => User::ACCOUNT_APPROVED,
            'password' => Hash::make('password123'),
        ]);

        // 1. Calon member mendaftar akun
        $registerResponse = $this->post(route('register.store'), [
            'name' => 'Rizky Pratama',
            'email' => 'rizky@example.test',
            'phone' => '081234567899',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $member = User::where('email', 'rizky@example.test')->firstOrFail();
        $this->assertEquals(User::ACCOUNT_PENDING, $member->account_status);
        $this->assertNotNull($member->status_token);
        $registerResponse->assertRedirect(route('account.status', $member->status_token));

        // 2. Calon member belum bisa login sebelum disetujui
        $blockedLogin = $this->post(route('login.attempt'), [
            'email' => 'rizky@example.test',
            'password' => 'password123',
        ]);
        $blockedLogin->assertRedirect(route('login'));
        $this->assertGuest();

        // 3. Admin menyetujui akun
        $this->actingAs($admin)
            ->post(route('admin.accounts.approve', $member))
            ->assertRedirect(route('admin.accounts.show', $member));

        $this->assertEquals(User::ACCOUNT_APPROVED, $member->fresh()->account_status);
        $member->refresh();

        // 4. Member login dan mengajukan pendaftaran member
        $this->actingAs($member)
            ->post(route('member.applications.store'), [
                'package_name' => 'Bulanan',
                'phone' => '081234567899',
                'birth_date' => '2000-01-15',
                'address' => 'Jl. Merdeka No. 10',
                'emergency_contact' => 'Ibu Sari - 081200001111',
                'fitness_goal' => 'Menjaga kebugaran harian',
            ])
            ->assertRedirect(route('member.dashboard'));

        $application = MemberApplication::where('user_id', $member->id)->firstOrFail();
        $this->assertEquals(MemberApplication::STATUS_PENDING, $application->status);
        $this->assertEquals(250000, $application->package_price);

        // 5. Admin menyetujui pengajuan member
        $this->actingAs($admin)
            ->post(route('admin.applications.approve', $application))
            ->assertRedirect(route('admin.applications.show', $application));

        $this->assertEquals(MemberApplication::STATUS_APPROVED, $application->fresh()->status);

        // 6. Member mengirim konfirmasi pembayaran beserta bukti bayar
        $proofFile = UploadedFile::fake()->image('bukti-transfer.jpg');
        $this->actingAs($member)
            ->post(route('member.payments.store'), [
                'payment_method' => 'Transfer BCA',
                'payment_date' => now()->toDateString(),
                'sender_name' => 'Rizky Pratama',
                'proof' => $proofFile,
                'notes' => 'Transfer paket bulanan',
            ])
            ->assertRedirect(route('member.dashboard'));

        $payment = Payment::where('user_id', $member->id)->firstOrFail();
        $this->assertEquals(Payment::STATUS_PENDING, $payment->status);
        Storage::disk('local')->assertExists($payment->proof_path);

        // 7. Admin menerima pembayaran dan mengaktifkan keanggotaan
        $this->actingAs($admin)
            ->post(route('admin.payments.approve', $payment))
            ->assertRedirect(route('admin.payments.show', $payment));

        $this->assertEquals(Payment::STATUS_APPROVED, $payment->fresh()->status);
        $this->assertEquals(MemberApplication::MEMBERSHIP_ACTIVE, $application->fresh()->membership_status);
        $this->assertNotNull($application->fresh()->membership_expires_at);
    }

    public function test_payment_rejection_allows_member_to_resubmit_and_requires_reason(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'account_status' => User::ACCOUNT_APPROVED,
        ]);

        $member = User::factory()->create([
            'role' => User::ROLE_MEMBER,
            'account_status' => User::ACCOUNT_APPROVED,
        ]);

        $application = MemberApplication::create([
            'user_id' => $member->id,
            'package_name' => 'Bulanan',
            'package_price' => 250000,
            'phone' => '081234567890',
            'birth_date' => '2000-02-02',
            'address' => 'Jl. Anggrek No. 2',
            'emergency_contact' => 'Budi - 081299990000',
            'fitness_goal' => 'Kardio',
            'status' => MemberApplication::STATUS_APPROVED,
            'membership_status' => MemberApplication::MEMBERSHIP_INACTIVE,
        ]);

        $this->actingAs($member)->post(route('member.payments.store'), [
            'payment_method' => 'QRIS ApexFit',
            'payment_date' => now()->toDateString(),
            'sender_name' => 'Member Demo',
            'proof' => UploadedFile::fake()->image('buram.png'),
        ]);

        $payment = Payment::firstOrFail();

        // Tolak tanpa alasan harus gagal validasi
        $this->actingAs($admin)
            ->post(route('admin.payments.reject', $payment), ['rejection_reason' => ''])
            ->assertSessionHasErrors('rejection_reason');

        // Tolak dengan alasan valid
        $this->actingAs($admin)
            ->post(route('admin.payments.reject', $payment), ['rejection_reason' => 'Foto bukti buram dan nominal tidak terlihat.'])
            ->assertRedirect(route('admin.payments.show', $payment));

        $this->assertEquals(Payment::STATUS_REJECTED, $payment->fresh()->status);

        // Member melihat alasan penolakan & mengirim ulang
        $this->actingAs($member)
            ->get(route('member.dashboard'))
            ->assertSee('Foto bukti buram dan nominal tidak terlihat.');

        $this->actingAs($member)->post(route('member.payments.store'), [
            'payment_method' => 'Transfer BCA',
            'payment_date' => now()->toDateString(),
            'sender_name' => 'Member Demo',
            'proof' => UploadedFile::fake()->image('jelas.png'),
        ])->assertRedirect(route('member.dashboard'));

        $this->assertEquals(2, Payment::where('user_id', $member->id)->count());
    }

    public function test_authorization_and_ownership_checks_are_enforced(): void
    {
        Storage::fake('local');

        $memberA = User::factory()->create([
            'role' => User::ROLE_MEMBER,
            'account_status' => User::ACCOUNT_APPROVED,
        ]);
        $memberB = User::factory()->create([
            'role' => User::ROLE_MEMBER,
            'account_status' => User::ACCOUNT_APPROVED,
        ]);

        $appA = MemberApplication::create([
            'user_id' => $memberA->id,
            'package_name' => 'Bulanan',
            'package_price' => 250000,
            'phone' => '081234567890',
            'birth_date' => '2000-02-02',
            'address' => 'Jl. Kenanga',
            'emergency_contact' => 'Ibu - 0812',
            'fitness_goal' => 'Stamina',
            'status' => MemberApplication::STATUS_APPROVED,
            'membership_status' => MemberApplication::MEMBERSHIP_INACTIVE,
        ]);

        $path = Storage::disk('local')->putFile('payment-proofs/' . $memberA->id, UploadedFile::fake()->image('proof.jpg'));
        $paymentA = Payment::create([
            'member_application_id' => $appA->id,
            'user_id' => $memberA->id,
            'amount' => 250000,
            'payment_method' => 'Transfer BCA',
            'payment_date' => now()->toDateString(),
            'sender_name' => 'Member A',
            'proof_path' => $path,
            'status' => Payment::STATUS_PENDING,
        ]);

        // Member tidak bisa buka admin dashboard
        $this->actingAs($memberA)->get(route('admin.dashboard'))->assertForbidden();

        // Member B tidak bisa melihat bukti bayar milik Member A
        $this->actingAs($memberB)->get(route('payments.proof', $paymentA))->assertForbidden();

        // Member A bisa melihat bukti bayarnya sendiri
        $this->actingAs($memberA)->get(route('payments.proof', $paymentA))->assertOk();
    }

    public function test_admin_can_crud_announcements(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'account_status' => User::ACCOUNT_APPROVED,
        ]);

        $this->actingAs($admin)->post(route('admin.announcements.store'), [
            'title' => 'Pengumuman Uji Coba',
            'category' => 'Umum',
            'content' => 'Isi pengumuman uji coba untuk member gym.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.dashboard', ['tab' => 'pengumuman']));

        $announcement = Announcement::where('title', 'Pengumuman Uji Coba')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.announcements.update', $announcement), [
            'title' => 'Pengumuman Diperbarui',
            'category' => 'Promo',
            'content' => 'Isi pengumuman setelah diperbarui oleh admin.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.dashboard', ['tab' => 'pengumuman']));

        $this->assertEquals('Pengumuman Diperbarui', $announcement->fresh()->title);

        $this->actingAs($admin)->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect(route('admin.dashboard', ['tab' => 'pengumuman']));

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_admin_dashboard_supports_search_and_pagination(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'account_status' => User::ACCOUNT_APPROVED,
        ]);

        User::factory()->count(12)->create([
            'role' => User::ROLE_MEMBER,
            'account_status' => User::ACCOUNT_PENDING,
        ]);

        User::factory()->create([
            'name' => 'Zlatan Khusus',
            'email' => 'zlatan.khusus@example.test',
            'role' => User::ROLE_MEMBER,
            'account_status' => User::ACCOUNT_PENDING,
        ]);

        // Halaman 1 menampilkan maksimal 10 data per halaman
        $pageOne = $this->actingAs($admin)->get(route('admin.dashboard'));
        $pageOne->assertOk();
        $pageOne->assertSee('accounts_page=2');

        // Pencarian akun memfilter hasil secara tepat
        $search = $this->actingAs($admin)->get(route('admin.dashboard', ['search_account' => 'Zlatan Khusus']));
        $search->assertOk();
        $search->assertSee('Zlatan Khusus');
        $search->assertSee('zlatan.khusus@example.test');
    }
}
