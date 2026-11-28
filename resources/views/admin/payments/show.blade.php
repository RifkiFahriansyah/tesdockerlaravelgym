@extends('layouts.dashboard')

@section('title', 'Detail Pembayaran — Admin ApexFit Gym')

@section('content')
<div class="max-w-3xl space-y-6">
    <div>
        <a href="{{ route('admin.dashboard') }}#antrean-pembayaran" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Dashboard Admin
        </a>
        <h1 class="mt-2 text-2xl font-extrabold text-slate-900">Detail Konfirmasi Pembayaran</h1>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900">{{ $payment->user->name }}</h2>
                <p class="text-sm text-slate-500">Paket {{ $payment->memberApplication->package_name }}</p>
            </div>
            <x-status-badge :status="$payment->status" :label="$payment->statusLabel()" />
        </div>

        <dl class="grid gap-4 sm:grid-cols-2 text-sm">
            <div class="rounded-xl bg-slate-50 p-3.5">
                <dt class="text-xs text-slate-500">Nominal Pembayaran</dt>
                <dd class="mt-0.5 font-extrabold text-slate-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</dd>
            </div>
            <div class="rounded-xl bg-slate-50 p-3.5">
                <dt class="text-xs text-slate-500">Metode Pembayaran</dt>
                <dd class="mt-0.5 font-semibold text-slate-900">{{ $payment->payment_method }}</dd>
            </div>
            <div class="rounded-xl bg-slate-50 p-3.5">
                <dt class="text-xs text-slate-500">Tanggal Transfer / Bayar</dt>
                <dd class="mt-0.5 font-semibold text-slate-900">{{ $payment->payment_date->translatedFormat('d M Y') }}</dd>
            </div>
            <div class="rounded-xl bg-slate-50 p-3.5">
                <dt class="text-xs text-slate-500">Nama Pengirim</dt>
                <dd class="mt-0.5 font-semibold text-slate-900">{{ $payment->sender_name }}</dd>
            </div>
            @if ($payment->notes)
                <div class="rounded-xl bg-slate-50 p-3.5 sm:col-span-2">
                    <dt class="text-xs text-slate-500">Catatan Member</dt>
                    <dd class="mt-0.5 text-slate-900">{{ $payment->notes }}</dd>
                </div>
            @endif
        </dl>

        {{-- Bukti Pembayaran --}}
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-sm font-bold text-slate-900">Bukti Pembayaran</h3>
                <a href="{{ route('payments.proof', $payment) }}" target="_blank" rel="noopener"
                   class="text-xs font-bold text-slate-700 underline hover:text-slate-900">
                    Buka di Tab Baru &rarr;
                </a>
            </div>
            @php
                $isPdf = str_ends_with(strtolower($payment->proof_path), '.pdf');
            @endphp
            @if ($isPdf)
                <p class="text-xs text-slate-600">File berformat PDF. Klik "Buka di Tab Baru" untuk memeriksa dokumen.</p>
            @else
                <img src="{{ route('payments.proof', $payment) }}"
                     alt="Bukti pembayaran dari {{ $payment->user->name }}"
                     class="max-h-96 w-auto rounded-lg border border-slate-200 bg-white object-contain" />
            @endif
        </div>

        @if ($payment->rejection_reason)
            <div class="rounded-xl border border-rose-300 bg-rose-50 p-4 text-sm text-rose-900">
                <span class="font-bold">Alasan Penolakan:</span> {{ $payment->rejection_reason }}
            </div>
        @endif

        @if ($payment->status === \App\Models\Payment::STATUS_PENDING)
            <div class="border-t border-slate-200 pt-5 grid gap-6 md:grid-cols-2">
                <form method="POST" action="{{ route('admin.payments.approve', $payment) }}" class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-4 space-y-3">
                    @csrf
                    <h3 class="text-sm font-bold text-emerald-900">Terima Pembayaran</h3>
                    <p class="text-xs text-emerald-800">Status pembayaran dan keanggotaan aktif akan diperbarui bersamaan dalam satu transaksi.</p>
                    <button type="submit"
                            class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700 transition">
                        Terima &amp; Aktifkan Member
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" class="rounded-xl border border-rose-200 bg-rose-50/50 p-4 space-y-3">
                    @csrf
                    <h3 class="text-sm font-bold text-rose-900">Tolak Pembayaran</h3>
                    <div>
                        <label for="rejection_reason" class="block text-xs font-semibold text-rose-900">Alasan Penolakan (Wajib)</label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="2" required
                                  class="mt-1 w-full rounded-lg border border-rose-300 bg-white px-3 py-2 text-sm text-slate-900"
                                  placeholder="Misal: Nominal transfer kurang atau bukti buram...">{{ old('rejection_reason') }}</textarea>
                    </div>
                    <button type="submit"
                            class="w-full rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-rose-700 transition">
                        Tolak Pembayaran
                    </button>
                </form>
            </div>
        @endif
    </section>
</div>
@endsection
