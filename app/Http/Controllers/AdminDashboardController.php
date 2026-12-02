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
    public function index(Request $request): View
    {
        $searchAccount = trim((string) $request->query('search_account', ''));
        $searchApplication = trim((string) $request->query('search_application', ''));
        $searchPayment = trim((string) $request->query('search_payment', ''));
        $searchAnnouncement = trim((string) $request->query('search_announcement', ''));

        $accounts = User::query()
            ->where('role', User::ROLE_MEMBER)
            ->when($searchAccount !== '', function ($query) use ($searchAccount) {
                $query->where(function ($q) use ($searchAccount) {
                    $q->where('name', 'like', "%{$searchAccount}%")
                        ->orWhere('email', 'like', "%{$searchAccount}%")
                        ->orWhere('phone', 'like', "%{$searchAccount}%");
                });
            })
            ->latest()
            ->paginate(10, ['*'], 'accounts_page')
            ->withQueryString()
            ->fragment('antrean-akun');

        $applications = MemberApplication::query()
            ->with('user')
            ->when($searchApplication !== '', function ($query) use ($searchApplication) {
                $query->where(function ($q) use ($searchApplication) {
                    $q->where('package_name', 'like', "%{$searchApplication}%")
                        ->orWhereHas('user', function ($uq) use ($searchApplication) {
                            $uq->where('name', 'like', "%{$searchApplication}%")
                                ->orWhere('email', 'like', "%{$searchApplication}%");
                        });
                });
            })
            ->latest()
            ->paginate(10, ['*'], 'applications_page')
            ->withQueryString()
            ->fragment('antrean-pengajuan');

        $payments = Payment::query()
            ->with(['user', 'memberApplication'])
            ->when($searchPayment !== '', function ($query) use ($searchPayment) {
                $query->where(function ($q) use ($searchPayment) {
                    $q->where('sender_name', 'like', "%{$searchPayment}%")
                        ->orWhere('payment_method', 'like', "%{$searchPayment}%")
                        ->orWhereHas('user', function ($uq) use ($searchPayment) {
                            $uq->where('name', 'like', "%{$searchPayment}%")
                                ->orWhere('email', 'like', "%{$searchPayment}%");
                        });
                });
            })
            ->latest()
            ->paginate(10, ['*'], 'payments_page')
            ->withQueryString()
            ->fragment('antrean-pembayaran');

        $announcements = Announcement::query()
            ->with('author')
            ->when($searchAnnouncement !== '', function ($query) use ($searchAnnouncement) {
                $query->where(function ($q) use ($searchAnnouncement) {
                    $q->where('title', 'like', "%{$searchAnnouncement}%")
                        ->orWhere('category', 'like', "%{$searchAnnouncement}%")
                        ->orWhere('content', 'like', "%{$searchAnnouncement}%");
                });
            })
            ->latest()
            ->paginate(10, ['*'], 'announcements_page')
            ->withQueryString()
            ->fragment('kelola-pengumuman');

        $stats = [
            'pending_accounts' => User::where('role', User::ROLE_MEMBER)
                ->where('account_status', User::ACCOUNT_PENDING)
                ->count(),
            'pending_applications' => MemberApplication::where('status', MemberApplication::STATUS_PENDING)->count(),
            'pending_payments' => Payment::where('status', Payment::STATUS_PENDING)->count(),
            'active_members' => MemberApplication::where('membership_status', MemberApplication::MEMBERSHIP_ACTIVE)->count(),
        ];

        return view('admin.dashboard', compact(
            'accounts',
            'applications',
            'payments',
            'announcements',
            'stats',
            'searchAccount',
            'searchApplication',
            'searchPayment',
            'searchAnnouncement'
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
