<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\MemberApplication;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $accounts = User::query()
            ->where('role', User::ROLE_MEMBER)
            ->latest()
            ->get();

        $applications = MemberApplication::query()
            ->with('user')
            ->latest()
            ->get();

        $payments = Payment::query()
            ->with(['user', 'memberApplication'])
            ->latest()
            ->get();

        $announcements = Announcement::query()
            ->with('author')
            ->latest()
            ->get();

        $stats = [
            'pending_accounts' => $accounts->where('account_status', User::ACCOUNT_PENDING)->count(),
            'pending_applications' => $applications->where('status', MemberApplication::STATUS_PENDING)->count(),
            'pending_payments' => $payments->where('status', Payment::STATUS_PENDING)->count(),
            'active_members' => $applications->where('membership_status', MemberApplication::MEMBERSHIP_ACTIVE)->count(),
        ];

        return view('admin.dashboard', compact(
            'accounts',
            'applications',
            'payments',
            'announcements',
            'stats'
        ));
    }

    public function showAccount(User $user): View
    {
        if ($user->isAdmin()) {
            abort(404);
        }

        $user->load('verifier');

        return view('admin.accounts.show', compact('user'));
    }

    public function approveAccount(Request $request, User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            abort(404);
        }

        if ($user->account_status !== User::ACCOUNT_PENDING) {
            return back()->with('error', 'Akun ini sudah diproses sebelumnya.');
        }

        $user->update([
            'account_status' => User::ACCOUNT_APPROVED,
            'rejection_reason' => null,
            'verified_at' => now(),
            'verified_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.accounts.show', $user)
            ->with('success', "Akun {$user->name} berhasil disetujui. Calon member kini dapat login.");
    }

    public function rejectAccount(Request $request, User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            abort(404);
        }

        if ($user->account_status !== User::ACCOUNT_PENDING) {
            return back()->with('error', 'Akun ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi agar calon member mengetahui perbaikannya.',
            'rejection_reason.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $user->update([
            'account_status' => User::ACCOUNT_REJECTED,
            'rejection_reason' => $validated['rejection_reason'],
            'verified_at' => now(),
            'verified_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.accounts.show', $user)
            ->with('success', "Akun {$user->name} telah ditolak beserta alasan penolakan.");
    }

    public function showApplication(MemberApplication $application): View
    {
        $application->load(['user', 'reviewer', 'payments']);

        return view('admin.applications.show', compact('application'));
    }

    public function approveApplication(Request $request, MemberApplication $application): RedirectResponse
    {
        if ($application->status !== MemberApplication::STATUS_PENDING) {
            return back()->with('error', 'Pengajuan pendaftaran member ini sudah diproses sebelumnya.');
        }

        $application->update([
            'status' => MemberApplication::STATUS_APPROVED,
            'rejection_reason' => null,
            'reviewed_at' => now(),
            'reviewed_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.applications.show', $application)
            ->with('success', "Pengajuan member atas nama {$application->user->name} disetujui.");
    }

    public function rejectApplication(Request $request, MemberApplication $application): RedirectResponse
    {
        if ($application->status !== MemberApplication::STATUS_PENDING) {
            return back()->with('error', 'Pengajuan pendaftaran member ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
            'rejection_reason.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $application->update([
            'status' => MemberApplication::STATUS_REJECTED,
            'rejection_reason' => $validated['rejection_reason'],
            'reviewed_at' => now(),
            'reviewed_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.applications.show', $application)
            ->with('success', "Pengajuan member atas nama {$application->user->name} telah ditolak.");
    }

    public function showPayment(Payment $payment): View
    {
        $payment->load(['user', 'memberApplication', 'reviewer']);

        return view('admin.payments.show', compact('payment'));
    }

    public function approvePayment(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->status !== Payment::STATUS_PENDING) {
            return back()->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        if ($payment->memberApplication->status !== MemberApplication::STATUS_APPROVED) {
            return back()->with('error', 'Pengajuan pendaftaran member terkait belum disetujui.');
        }

        DB::transaction(function () use ($request, $payment): void {
            $application = $payment->memberApplication;
            $durationMonths = MemberApplication::PACKAGES[$application->package_name]['duration_months'] ?? 1;
            $now = now();

            $payment->update([
                'status' => Payment::STATUS_APPROVED,
                'rejection_reason' => null,
                'reviewed_at' => $now,
                'reviewed_by' => $request->user()->id,
            ]);

            $application->update([
                'membership_status' => MemberApplication::MEMBERSHIP_ACTIVE,
                'membership_started_at' => $now,
                'membership_expires_at' => $now->copy()->addMonths($durationMonths),
            ]);
        });

        return redirect()
            ->route('admin.payments.show', $payment)
            ->with('success', "Pembayaran diterima! Keanggotaan {$payment->user->name} kini aktif.");
    }

    public function rejectPayment(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->status !== Payment::STATUS_PENDING) {
            return back()->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan pembayaran wajib diisi.',
            'rejection_reason.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $payment->update([
            'status' => Payment::STATUS_REJECTED,
            'rejection_reason' => $validated['rejection_reason'],
            'reviewed_at' => now(),
            'reviewed_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.payments.show', $payment)
            ->with('success', "Pembayaran atas nama {$payment->user->name} ditolak. Calon member dapat mengirim konfirmasi ulang.");
    }
}
