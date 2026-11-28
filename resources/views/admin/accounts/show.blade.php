@extends('layouts.dashboard')

@section('title', 'Detail Akun — Admin ApexFit Gym')

@section('content')
<div class="max-w-3xl space-y-6">
    <div>
        <a href="{{ route('admin.dashboard') }}#antrean-akun" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Dashboard Admin
        </a>
        <h1 class="mt-2 text-2xl font-extrabold text-slate-900">Detail Pendaftaran Akun</h1>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900">{{ $user->name }}</h2>
                <p class="text-sm text-slate-500">{{ $user->email }}</p>
            </div>
            <x-status-badge :status="$user->account_status" :label="$user->accountStatusLabel()" />
        </div>

        <dl class="grid gap-4 sm:grid-cols-2 text-sm">
            <div class="rounded-xl bg-slate-50 p-3.5">
                <dt class="text-xs text-slate-500">Nomor Telepon</dt>
                <dd class="mt-0.5 font-semibold text-slate-900">{{ $user->phone ?? '-' }}</dd>
            </div>
            <div class="rounded-xl bg-slate-50 p-3.5">
                <dt class="text-xs text-slate-500">Tanggal Daftar</dt>
                <dd class="mt-0.5 font-semibold text-slate-900">{{ $user->created_at->translatedFormat('d M Y, H:i') }}</dd>
            </div>
            <div class="rounded-xl bg-slate-50 p-3.5 sm:col-span-2">
                <dt class="text-xs text-slate-500">Tautan Status Calon Member</dt>
                <dd class="mt-0.5 break-all font-mono text-xs text-slate-700">{{ route('account.status', $user->status_token) }}</dd>
            </div>
        </dl>

        @if ($user->rejection_reason)
            <div class="rounded-xl border border-rose-300 bg-rose-50 p-4 text-sm text-rose-900">
                <span class="font-bold">Alasan Penolakan:</span> {{ $user->rejection_reason }}
            </div>
        @endif

        @if ($user->account_status === \App\Models\User::ACCOUNT_PENDING)
            <div class="border-t border-slate-200 pt-5 grid gap-6 md:grid-cols-2">
                <form method="POST" action="{{ route('admin.accounts.approve', $user) }}" class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-4 space-y-3">
                    @csrf
                    <h3 class="text-sm font-bold text-emerald-900">Setujui Akun</h3>
                    <p class="text-xs text-emerald-800">Calon member akan dapat login dan mengisi formulir pendaftaran member.</p>
                    <button type="submit"
                            class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700 transition">
                        Setujui Akun
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.accounts.reject', $user) }}" class="rounded-xl border border-rose-200 bg-rose-50/50 p-4 space-y-3">
                    @csrf
                    <h3 class="text-sm font-bold text-rose-900">Tolak Akun</h3>
                    <div>
                        <label for="rejection_reason" class="block text-xs font-semibold text-rose-900">Alasan Penolakan (Wajib)</label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="2" required
                                  class="mt-1 w-full rounded-lg border border-rose-300 bg-white px-3 py-2 text-sm text-slate-900"
                                  placeholder="Jelaskan alasan penolakan...">{{ old('rejection_reason') }}</textarea>
                    </div>
                    <button type="submit"
                            class="w-full rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-rose-700 transition">
                        Tolak Akun
                    </button>
                </form>
            </div>
        @endif
    </section>
</div>
@endsection
