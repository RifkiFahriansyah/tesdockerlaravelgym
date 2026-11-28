@extends('layouts.dashboard')

@section('title', 'Detail Pengajuan Member — Admin ApexFit Gym')

@section('content')
<div class="max-w-3xl space-y-6">
    <div>
        <a href="{{ route('admin.dashboard') }}#antrean-pengajuan" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Dashboard Admin
        </a>
        <h1 class="mt-2 text-2xl font-extrabold text-slate-900">Detail Pengajuan Pendaftaran Member</h1>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900">{{ $application->user->name }}</h2>
                <p class="text-sm text-slate-500">{{ $application->user->email }}</p>
            </div>
            <x-status-badge :status="$application->status" :label="$application->statusLabel()" />
        </div>

        <dl class="grid gap-4 sm:grid-cols-2 text-sm">
            <div class="rounded-xl bg-slate-50 p-3.5">
                <dt class="text-xs text-slate-500">Paket Keanggotaan</dt>
                <dd class="mt-0.5 font-bold text-slate-900">
                    {{ $application->package_name }} (Rp {{ number_format($application->package_price, 0, ',', '.') }})
                </dd>
            </div>
            <div class="rounded-xl bg-slate-50 p-3.5">
                <dt class="text-xs text-slate-500">Nomor Telepon</dt>
                <dd class="mt-0.5 font-semibold text-slate-900">{{ $application->phone }}</dd>
            </div>
            <div class="rounded-xl bg-slate-50 p-3.5">
                <dt class="text-xs text-slate-500">Tanggal Lahir</dt>
                <dd class="mt-0.5 font-semibold text-slate-900">{{ $application->birth_date->translatedFormat('d M Y') }}</dd>
            </div>
            <div class="rounded-xl bg-slate-50 p-3.5">
                <dt class="text-xs text-slate-500">Kontak Darurat</dt>
                <dd class="mt-0.5 font-semibold text-slate-900">{{ $application->emergency_contact }}</dd>
            </div>
            <div class="rounded-xl bg-slate-50 p-3.5 sm:col-span-2">
                <dt class="text-xs text-slate-500">Alamat Domisili</dt>
                <dd class="mt-0.5 font-semibold text-slate-900">{{ $application->address }}</dd>
            </div>
            <div class="rounded-xl bg-slate-50 p-3.5 sm:col-span-2">
                <dt class="text-xs text-slate-500">Tujuan Latihan</dt>
                <dd class="mt-0.5 font-semibold text-slate-900">{{ $application->fitness_goal }}</dd>
            </div>
        </dl>

        @if ($application->rejection_reason)
            <div class="rounded-xl border border-rose-300 bg-rose-50 p-4 text-sm text-rose-900">
                <span class="font-bold">Alasan Penolakan:</span> {{ $application->rejection_reason }}
            </div>
        @endif

        @if ($application->status === \App\Models\MemberApplication::STATUS_PENDING)
            <div class="border-t border-slate-200 pt-5 grid gap-6 md:grid-cols-2">
                <form method="POST" action="{{ route('admin.applications.approve', $application) }}" class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-4 space-y-3">
                    @csrf
                    <h3 class="text-sm font-bold text-emerald-900">Setujui Pengajuan Member</h3>
                    <p class="text-xs text-emerald-800">Setelah disetujui, calon member dapat melanjutkan ke tahap konfirmasi pembayaran.</p>
                    <button type="submit"
                            class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-700 transition">
                        Setujui Pengajuan
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.applications.reject', $application) }}" class="rounded-xl border border-rose-200 bg-rose-50/50 p-4 space-y-3">
                    @csrf
                    <h3 class="text-sm font-bold text-rose-900">Tolak Pengajuan Member</h3>
                    <div>
                        <label for="rejection_reason" class="block text-xs font-semibold text-rose-900">Alasan Penolakan (Wajib)</label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="2" required
                                  class="mt-1 w-full rounded-lg border border-rose-300 bg-white px-3 py-2 text-sm text-slate-900"
                                  placeholder="Jelaskan alasan penolakan...">{{ old('rejection_reason') }}</textarea>
                    </div>
                    <button type="submit"
                            class="w-full rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-rose-700 transition">
                        Tolak Pengajuan
                    </button>
                </form>
            </div>
        @endif
    </section>
</div>
@endsection
