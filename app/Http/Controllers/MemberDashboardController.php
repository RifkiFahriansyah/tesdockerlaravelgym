<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\MemberApplication;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $application = $user->latestApplication()
            ->with(['payments' => fn ($query) => $query->latest()])
            ->first();
        $latestPayment = $application?->payments->first();

        $announcements = Announcement::query()
            ->where('is_published', true)
            ->latest('published_at')
            ->take(5)
            ->get();

        $packages = MemberApplication::PACKAGES;
        $paymentMethods = Payment::METHODS;

        $tracker = $this->buildTrackerState($application, $latestPayment);

        return view('member.dashboard', compact(
            'user',
            'application',
            'latestPayment',
            'announcements',
            'packages',
            'paymentMethods',
            'tracker'
        ));
    }

    public function storeApplication(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->isAccountApproved()) {
            return back()->with('error', 'Akun Anda belum disetujui admin.');
        }

        $existing = $user->latestApplication;
        if ($existing && in_array($existing->status, [MemberApplication::STATUS_PENDING, MemberApplication::STATUS_APPROVED], true)) {
            return back()->with('error', 'Anda sudah memiliki pengajuan pendaftaran member yang sedang diproses atau sudah disetujui.');
        }

        $validated = $request->validate([
            'package_name' => ['required', Rule::in(array_keys(MemberApplication::PACKAGES))],
            'phone' => ['required', 'string', 'max:30'],
            'birth_date' => ['required', 'date', 'before:today'],
            'address' => ['required', 'string', 'max:500'],
            'emergency_contact' => ['required', 'string', 'max:100'],
            'fitness_goal' => ['required', 'string', 'max:150'],
        ], [
            'package_name.required' => 'Pilih salah satu paket keanggotaan.',
            'package_name.in' => 'Paket keanggotaan tidak valid.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
            'birth_date.before' => 'Tanggal lahir harus sebelum hari ini.',
            'address.required' => 'Alamat domisili wajib diisi.',
            'emergency_contact.required' => 'Kontak darurat wajib diisi.',
            'fitness_goal.required' => 'Tujuan latihan wajib diisi.',
        ]);

        $packagePrice = MemberApplication::PACKAGES[$validated['package_name']]['price'];

        MemberApplication::create([
            'user_id' => $user->id,
            'package_name' => $validated['package_name'],
            'package_price' => $packagePrice,
            'phone' => $validated['phone'],
            'birth_date' => $validated['birth_date'],
            'address' => $validated['address'],
            'emergency_contact' => $validated['emergency_contact'],
            'fitness_goal' => $validated['fitness_goal'],
            'status' => MemberApplication::STATUS_PENDING,
            'membership_status' => MemberApplication::MEMBERSHIP_INACTIVE,
        ]);

        return redirect()
            ->route('member.dashboard')
            ->with('success', 'Pengajuan pendaftaran member berhasil dikirim dan sedang menunggu verifikasi admin.');
    }

    public function storePayment(Request $request): RedirectResponse
    {
        $user = $request->user();
        $application = $user->latestApplication()->with('latestPayment')->first();

        if (! $application || $application->status !== MemberApplication::STATUS_APPROVED) {
            return back()->with('error', 'Konfirmasi pembayaran hanya dapat dilakukan setelah pengajuan pendaftaran member disetujui admin.');
        }

        $latestPayment = $application->latestPayment;
        if ($latestPayment && in_array($latestPayment->status, [Payment::STATUS_PENDING, Payment::STATUS_APPROVED], true)) {
            return back()->with('error', 'Anda sudah mengirimkan konfirmasi pembayaran yang sedang diverifikasi atau telah diterima.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(Payment::METHODS)],
            'payment_date' => ['required', 'date', 'before_or_equal:today'],
            'sender_name' => ['required', 'string', 'max:120'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'payment_date.required' => 'Tanggal pembayaran wajib diisi.',
            'payment_date.before_or_equal' => 'Tanggal pembayaran tidak boleh melebihi hari ini.',
            'sender_name.required' => 'Nama pengirim rekening/e-wallet wajib diisi.',
            'proof.required' => 'Bukti pembayaran wajib diunggah.',
            'proof.mimes' => 'Bukti pembayaran harus berupa file JPG, PNG, atau PDF.',
            'proof.max' => 'Ukuran file bukti pembayaran maksimal 4 MB.',
        ]);

        $path = Storage::disk('local')->putFile("payment-proofs/{$user->id}", $request->file('proof'));

        Payment::create([
            'member_application_id' => $application->id,
            'user_id' => $user->id,
            'amount' => $application->package_price,
            'payment_method' => $validated['payment_method'],
            'payment_date' => $validated['payment_date'],
            'sender_name' => $validated['sender_name'],
            'proof_path' => $path,
            'notes' => $validated['notes'] ?? null,
            'status' => Payment::STATUS_PENDING,
        ]);

        return redirect()
            ->route('member.dashboard')
            ->with('success', 'Konfirmasi pembayaran berhasil dikirim! Tim admin akan segera memverifikasi bukti pembayaran Anda.');
    }

    /**
     * @return array<string, mixed>
     */
    private function buildTrackerState(?MemberApplication $application, ?Payment $latestPayment): array
    {
        if (! $application) {
            return [
                'active_stage' => 'application',
                'primary_action_label' => 'Isi Formulir Pendaftaran Member',
                'primary_action_target' => '#panel-pengajuan',
                'summary' => 'Akun Anda sudah aktif. Lanjutkan dengan mengajukan pendaftaran member.',
            ];
        }

        if ($application->status === MemberApplication::STATUS_PENDING) {
            return [
                'active_stage' => 'application',
                'primary_action_label' => 'Pantau Status Pengajuan',
                'primary_action_target' => '#panel-pengajuan',
                'summary' => 'Pengajuan pendaftaran member Anda sedang ditinjau oleh admin.',
            ];
        }

        if ($application->status === MemberApplication::STATUS_REJECTED) {
            return [
                'active_stage' => 'application',
                'primary_action_label' => 'Ajukan Ulang Pendaftaran Member',
                'primary_action_target' => '#panel-pengajuan',
                'summary' => 'Pengajuan sebelumnya ditolak. Periksa alasan penolakan lalu ajukan ulang.',
            ];
        }

        if (! $latestPayment) {
            return [
                'active_stage' => 'payment',
                'primary_action_label' => 'Kirim Konfirmasi Pembayaran',
                'primary_action_target' => '#panel-pembayaran',
                'summary' => 'Pengajuan member disetujui! Lakukan pembayaran dan unggah bukti bayar.',
            ];
        }

        if ($latestPayment->status === Payment::STATUS_PENDING) {
            return [
                'active_stage' => 'payment',
                'primary_action_label' => 'Lihat Detail Konfirmasi Pembayaran',
                'primary_action_target' => '#panel-pembayaran',
                'summary' => 'Bukti pembayaran Anda telah diterima dan sedang diverifikasi admin.',
            ];
        }

        if ($latestPayment->status === Payment::STATUS_REJECTED) {
            return [
                'active_stage' => 'payment',
                'primary_action_label' => 'Kirim Konfirmasi Ulang Pembayaran',
                'primary_action_target' => '#panel-pembayaran',
                'summary' => 'Pembayaran sebelumnya ditolak. Periksa catatan admin lalu unggah ulang bukti bayar.',
            ];
        }

        return [
            'active_stage' => 'completed',
            'primary_action_label' => 'Lihat Kartu Keanggotaan Aktif',
            'primary_action_target' => '#panel-pembayaran',
            'summary' => 'Selamat! Keanggotaan gym Anda sudah aktif dan siap digunakan.',
        ];
    }
}
