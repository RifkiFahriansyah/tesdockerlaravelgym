@extends('layouts.public')

@section('title', 'Status Pendaftaran Akun — ApexFit Gym')

@section('content')
<section class="mx-auto max-w-xl px-4 py-12 sm:px-6">
    <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6 sm:p-8 shadow-xl space-y-6">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-lime-400">Pelacakan Status Akun</span>
            <h1 class="mt-2 text-2xl font-extrabold text-white">Status Pendaftaran Akun</h1>
            <p class="mt-1 text-sm text-zinc-400">
                Halo <strong class="text-white">{{ $user->name }}</strong> ({{ $user->email }}). Berikut status verifikasi akun Anda saat ini.
            </p>
        </div>

        @if ($user->account_status === \App\Models\User::ACCOUNT_APPROVED)
            <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 p-5 space-y-3">
                <div class="flex items-center gap-2 text-emerald-300 font-bold">
                    <span class="inline-block h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                    <span>Status: Akun Disetujui</span>
                </div>
                <p class="text-sm text-emerald-100">
                    Akun Anda telah diverifikasi oleh admin{{ $user->verified_at ? ' pada ' . $user->verified_at->translatedFormat('d M Y, H:i') : '' }}. Silakan login untuk mengajukan pendaftaran member.
                </p>
                <a href="{{ route('login') }}"
                   class="inline-flex items-center rounded-xl bg-lime-400 px-5 py-2.5 text-sm font-extrabold text-zinc-950 hover:bg-lime-300 transition">
                    Lanjut ke Halaman Login &rarr;
                </a>
            </div>
        @elseif ($user->account_status === \App\Models\User::ACCOUNT_REJECTED)
            <div class="rounded-xl border border-rose-500/40 bg-rose-500/10 p-5 space-y-3" role="alert">
                <div class="flex items-center gap-2 text-rose-300 font-bold">
                    <span class="inline-block h-2.5 w-2.5 rounded-full bg-rose-400"></span>
                    <span>Status: Akun Ditolak</span>
                </div>
                <p class="text-sm text-rose-100">
                    Mohon maaf, pendaftaran akun Anda belum dapat disetujui.
                </p>
                @if ($user->rejection_reason)
                    <div class="rounded-lg border border-rose-500/30 bg-zinc-950/60 p-3 text-sm text-rose-200">
                        <span class="font-semibold">Alasan Penolakan:</span> {{ $user->rejection_reason }}
                    </div>
                @endif
            </div>
        @else
            <div class="rounded-xl border border-amber-500/40 bg-amber-500/10 p-5 space-y-3">
                <div class="flex items-center gap-2 text-amber-300 font-bold">
                    <span class="inline-block h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                    <span>Status: Menunggu Persetujuan Admin</span>
                </div>
                <p class="text-sm text-amber-100">
                    Data akun Anda sudah kami terima dan berada di antrean verifikasi admin. Muat ulang halaman ini secara berkala untuk melihat pembaruan.
                </p>
            </div>
        @endif

        <div class="rounded-xl border border-zinc-800 bg-zinc-950 p-4 text-xs text-zinc-400 space-y-1.5">
            <p class="font-semibold text-zinc-200">Tautan Acak Status Akun Anda (Simpan/Bookmark):</p>
            <p class="break-all font-mono text-lime-400">{{ route('account.status', $user->status_token) }}</p>
        </div>
    </div>
</section>
@endsection
