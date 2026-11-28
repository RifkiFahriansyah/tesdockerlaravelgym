@extends('layouts.dashboard')

@section('title', 'Dashboard Calon Member — ApexFit Gym')

@section('content')
<div class="space-y-8">
    {{-- Header & Ringkasan Aksi Utama --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Progres Pendaftaran</p>
                <h1 class="mt-1 text-2xl font-extrabold text-slate-900">Halo, {{ $user->name }}</h1>
                <p class="mt-1 text-sm text-slate-600">{{ $tracker['summary'] }}</p>
            </div>
            <a href="{{ $tracker['primary_action_target'] }}"
               class="inline-flex shrink-0 items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-bold text-lime-400 hover:bg-slate-800 transition">
                {{ $tracker['primary_action_label'] }} &darr;
            </a>
        </div>

        {{-- Pelacak 3 Tahap: Akun -> Pendaftaran Member -> Pembayaran --}}
        @php
            $stage1Done = $user->isAccountApproved();
            $stage2Done = $application && $application->status === \App\Models\MemberApplication::STATUS_APPROVED;
            $stage3Done = $latestPayment && $latestPayment->status === \App\Models\Payment::STATUS_APPROVED && $application?->membership_status === \App\Models\MemberApplication::MEMBERSHIP_ACTIVE;

            $activeStage = $tracker['active_stage'];
        @endphp

        <ol class="mt-6 grid gap-4 md:grid-cols-3" aria-label="Pelacak tiga tahap pendaftaran">
            {{-- Tahap 1: Akun --}}
            <li class="rounded-xl border p-4 {{ $stage1Done ? 'border-emerald-300 bg-emerald-50/70' : 'border-slate-200 bg-slate-50' }}">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Tahap 1 &middot; Akun</span>
                    <x-status-badge status="approved" label="Selesai" />
                </div>
                <p class="mt-2 text-sm font-bold text-slate-900">Verifikasi Akun</p>
                <p class="mt-1 text-xs text-slate-600">{{ $user->accountStatusLabel() }}</p>
            </li>

            {{-- Tahap 2: Pendaftaran Member --}}
            <li class="rounded-xl border p-4 {{ $activeStage === 'application' ? 'border-slate-900 bg-white ring-2 ring-lime-400' : ($stage2Done ? 'border-emerald-300 bg-emerald-50/70' : 'border-slate-200 bg-slate-50') }}">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Tahap 2 &middot; Pendaftaran Member</span>
                    @if ($activeStage === 'application')
                        <span class="rounded-full bg-slate-900 px-2.5 py-0.5 text-xs font-bold text-lime-400">Tahap Aktif</span>
                    @elseif ($stage2Done)
                        <x-status-badge status="approved" label="Selesai" />
                    @endif
                </div>
                <p class="mt-2 text-sm font-bold text-slate-900">Pengajuan Keanggotaan</p>
                <div class="mt-1.5">
                    @if ($application)
                        <x-status-badge :status="$application->status" :label="$application->statusLabel()" />
                    @else
                        <span class="text-xs text-slate-600">Belum mengajukan formulir</span>
                    @endif
                </div>
            </li>

            {{-- Tahap 3: Pembayaran --}}
            <li class="rounded-xl border p-4 {{ $activeStage === 'payment' ? 'border-slate-900 bg-white ring-2 ring-lime-400' : ($stage3Done ? 'border-emerald-300 bg-emerald-50/70' : 'border-slate-200 bg-slate-50') }}">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Tahap 3 &middot; Pembayaran</span>
                    @if ($activeStage === 'payment')
                        <span class="rounded-full bg-slate-900 px-2.5 py-0.5 text-xs font-bold text-lime-400">Tahap Aktif</span>
                    @elseif ($stage3Done)
                        <x-status-badge status="approved" label="Selesai" />
                    @else
                        <span class="text-xs font-semibold text-slate-500">Menunggu Tahap 2</span>
                    @endif
                </div>
                <p class="mt-2 text-sm font-bold text-slate-900">Konfirmasi Pembayaran</p>
                <div class="mt-1.5">
                    @if ($latestPayment)
                        <x-status-badge :status="$latestPayment->status" :label="$latestPayment->statusLabel()" />
                    @else
                        <span class="text-xs text-slate-600">
                            {{ $stage2Done ? 'Siap kirim bukti pembayaran' : 'Terbuka setelah pengajuan disetujui' }}
                        </span>
                    @endif
                </div>
            </li>
        </ol>
    </section>

    <div class="grid gap-8 lg:grid-cols-12">
        {{-- Kolom Utama: Pengajuan & Pembayaran --}}
        <div class="space-y-8 lg:col-span-8">
            {{-- Panel Tahap 2: Pendaftaran Member --}}
            <section id="panel-pengajuan" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Pendaftaran Member Baru</h2>
                        <p class="text-xs text-slate-500">Status pengajuan dicatat terpisah dari status akun dan pembayaran.</p>
                    </div>
                    @if ($application)
                        <x-status-badge :status="$application->status" :label="$application->statusLabel()" />
                    @endif
                </div>

                @if ($application && $application->status === \App\Models\MemberApplication::STATUS_REJECTED)
                    <div class="mt-4 rounded-xl border border-rose-300 bg-rose-50 p-4 text-sm text-rose-900" role="alert">
                        <p class="font-bold">Pengajuan Anda sebelumnya ditolak oleh admin.</p>
                        @if ($application->rejection_reason)
                            <p class="mt-1"><span class="font-semibold">Alasan Penolakan:</span> {{ $application->rejection_reason }}</p>
                        @endif
                        <p class="mt-2 text-xs text-rose-700">Silakan perbaiki data dan ajukan ulang formulir pendaftaran member di bawah ini.</p>
                    </div>
                @endif

                @if (! $application || $application->status === \App\Models\MemberApplication::STATUS_REJECTED)
                    <form method="POST" action="{{ route('member.applications.store') }}" class="mt-5 space-y-4">
                        @csrf

                        <div>
                            <label for="package_name" class="block text-sm font-semibold text-slate-800">Pilih Paket Keanggotaan</label>
                            <select id="package_name" name="package_name" required
                                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
                                <option value="">-- Pilih Paket --</option>
                                @foreach ($packages as $name => $info)
                                    <option value="{{ $name }}" @selected(old('package_name', $application?->package_name) === $name)>
                                        {{ $name }} — Rp {{ number_format($info['price'], 0, ',', '.') }} ({{ $info['duration_months'] }} bulan)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-slate-800">Nomor Telepon / WhatsApp</label>
                                <input id="phone" name="phone" type="text" required
                                       value="{{ old('phone', $application?->phone ?? $user->phone) }}"
                                       class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none"
                                       placeholder="0812xxxxxxxx">
                            </div>
                            <div>
                                <label for="birth_date" class="block text-sm font-semibold text-slate-800">Tanggal Lahir</label>
                                <input id="birth_date" name="birth_date" type="date" required
                                       value="{{ old('birth_date', $application?->birth_date?->format('Y-m-d')) }}"
                                       class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label for="address" class="block text-sm font-semibold text-slate-800">Alamat Domisili</label>
                            <textarea id="address" name="address" rows="2" required
                                      class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none"
                                      placeholder="Alamat lengkap tempat tinggal Anda">{{ old('address', $application?->address) }}</textarea>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="emergency_contact" class="block text-sm font-semibold text-slate-800">Kontak Darurat</label>
                                <input id="emergency_contact" name="emergency_contact" type="text" required
                                       value="{{ old('emergency_contact', $application?->emergency_contact) }}"
                                       class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none"
                                       placeholder="Nama &amp; No. HP Keluarga">
                            </div>
                            <div>
                                <label for="fitness_goal" class="block text-sm font-semibold text-slate-800">Tujuan Latihan</label>
                                <input id="fitness_goal" name="fitness_goal" type="text" required
                                       value="{{ old('fitness_goal', $application?->fitness_goal) }}"
                                       class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none"
                                       placeholder="Contoh: Penurunan berat badan / Massa otot">
                            </div>
                        </div>

                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-lime-400 hover:bg-slate-800 transition">
                            {{ $application ? 'Ajukan Ulang Pendaftaran Member' : 'Kirim Pengajuan Pendaftaran Member' }}
                        </button>
                    </form>
                @else
                    <dl class="mt-5 grid gap-4 sm:grid-cols-2 text-sm">
                        <div class="rounded-xl bg-slate-50 p-3.5">
                            <dt class="text-xs text-slate-500">Paket Pilihan</dt>
                            <dd class="mt-0.5 font-bold text-slate-900">
                                {{ $application->package_name }} (Rp {{ number_format($application->package_price, 0, ',', '.') }})
                            </dd>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3.5">
                            <dt class="text-xs text-slate-500">Tanggal Pengajuan</dt>
                            <dd class="mt-0.5 font-semibold text-slate-900">{{ $application->created_at->translatedFormat('d M Y, H:i') }}</dd>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3.5">
                            <dt class="text-xs text-slate-500">Tujuan Latihan</dt>
                            <dd class="mt-0.5 font-semibold text-slate-900">{{ $application->fitness_goal }}</dd>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3.5">
                            <dt class="text-xs text-slate-500">Kontak Darurat</dt>
                            <dd class="mt-0.5 font-semibold text-slate-900">{{ $application->emergency_contact }}</dd>
                        </div>
                    </dl>
                @endif
            </section>

            {{-- Panel Tahap 3: Konfirmasi Pembayaran --}}
            <section id="panel-pembayaran" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Pembayaran &amp; Aktivasi Keanggotaan</h2>
                        <p class="text-xs text-slate-500">Terbuka setelah pengajuan pendaftaran member disetujui admin.</p>
                    </div>
                    @if ($latestPayment)
                        <x-status-badge :status="$latestPayment->status" :label="$latestPayment->statusLabel()" />
                    @endif
                </div>

                @if (! $application || $application->status !== \App\Models\MemberApplication::STATUS_APPROVED)
                    <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-5 text-sm text-slate-600">
                        Tahap pembayaran belum dapat diakses. Selesaikan dan tunggu persetujuan pada tahap <strong>Pendaftaran Member</strong> terlebih dahulu.
                    </div>
                @else
                    @if ($application->membership_status === \App\Models\MemberApplication::MEMBERSHIP_ACTIVE)
                        <div class="mt-5 rounded-2xl border border-emerald-300 bg-emerald-50 p-5 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">Kartu Keanggotaan Aktif</span>
                                <x-status-badge status="active" label="Keanggotaan Aktif" />
                            </div>
                            <p class="text-lg font-extrabold text-slate-900">
                                {{ $user->name }} &mdash; Paket {{ $application->package_name }}
                            </p>
                            <p class="text-sm text-emerald-900">
                                Berlaku mulai <strong>{{ $application->membership_started_at?->translatedFormat('d M Y') }}</strong>
                                hingga <strong>{{ $application->membership_expires_at?->translatedFormat('d M Y') }}</strong>.
                            </p>
                        </div>
                    @endif

                    @if ($latestPayment && $latestPayment->status === \App\Models\Payment::STATUS_REJECTED)
                        <div class="mt-5 rounded-xl border border-rose-300 bg-rose-50 p-4 text-sm text-rose-900" role="alert">
                            <p class="font-bold">Konfirmasi pembayaran Anda ditolak oleh admin.</p>
                            @if ($latestPayment->rejection_reason)
                                <p class="mt-1"><span class="font-semibold">Alasan Penolakan:</span> {{ $latestPayment->rejection_reason }}</p>
                            @endif
                            <p class="mt-2 text-xs text-rose-700">Silakan kirim ulang konfirmasi dan unggah bukti pembayaran yang valid di bawah ini.</p>
                        </div>
                    @endif

                    @if (! $latestPayment || $latestPayment->status === \App\Models\Payment::STATUS_REJECTED)
                        <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700">
                            <p class="font-bold text-slate-900">Informasi Pembayaran Paket {{ $application->package_name }}</p>
                            <p class="mt-1">Nominal yang harus dibayar: <strong class="text-slate-900">Rp {{ number_format($application->package_price, 0, ',', '.') }}</strong></p>
                            <p class="mt-1 text-xs text-slate-600">Rekening Tujuan: BCA 8810-234-567 a.n. ApexFit Gym &middot; Mandiri 1130-098-765 a.n. ApexFit Gym</p>
                        </div>

                        <form method="POST" action="{{ route('member.payments.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                            @csrf

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="payment_method" class="block text-sm font-semibold text-slate-800">Metode Pembayaran</label>
                                    <select id="payment_method" name="payment_method" required
                                            class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
                                        <option value="">-- Pilih Metode --</option>
                                        @foreach ($paymentMethods as $method)
                                            <option value="{{ $method }}" @selected(old('payment_method') === $method)>{{ $method }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="payment_date" class="block text-sm font-semibold text-slate-800">Tanggal Transfer / Bayar</label>
                                    <input id="payment_date" name="payment_date" type="date" required
                                           value="{{ old('payment_date', now()->toDateString()) }}"
                                           class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label for="sender_name" class="block text-sm font-semibold text-slate-800">Nama Pengirim Rekening / E-Wallet</label>
                                <input id="sender_name" name="sender_name" type="text" required
                                       value="{{ old('sender_name', $user->name) }}"
                                       class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
                            </div>

                            <div>
                                <label for="proof" class="block text-sm font-semibold text-slate-800">Unggah Bukti Pembayaran (JPG, PNG, atau PDF, maks 4 MB)</label>
                                <input id="proof" name="proof" type="file" accept=".jpg,.jpeg,.png,.pdf" required
                                       class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-lime-400">
                            </div>

                            <div>
                                <label for="notes" class="block text-sm font-semibold text-slate-800">Catatan Tambahan (Opsional)</label>
                                <textarea id="notes" name="notes" rows="2"
                                          class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none"
                                          placeholder="Contoh: Transfer via m-BCA pukul 14.15 WIB">{{ old('notes') }}</textarea>
                            </div>

                            <button type="submit"
                                    class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-lime-400 hover:bg-slate-800 transition">
                                {{ $latestPayment ? 'Kirim Konfirmasi Ulang Pembayaran' : 'Kirim Konfirmasi Pembayaran' }}
                            </button>
                        </form>
                    @else
                        <dl class="mt-5 grid gap-4 sm:grid-cols-2 text-sm">
                            <div class="rounded-xl bg-slate-50 p-3.5">
                                <dt class="text-xs text-slate-500">Metode &amp; Nominal</dt>
                                <dd class="mt-0.5 font-bold text-slate-900">
                                    {{ $latestPayment->payment_method }} &mdash; Rp {{ number_format($latestPayment->amount, 0, ',', '.') }}
                                </dd>
                            </div>
                            <div class="rounded-xl bg-slate-50 p-3.5">
                                <dt class="text-xs text-slate-500">Tanggal Bayar &amp; Pengirim</dt>
                                <dd class="mt-0.5 font-semibold text-slate-900">
                                    {{ $latestPayment->payment_date->translatedFormat('d M Y') }} ({{ $latestPayment->sender_name }})
                                </dd>
                            </div>
                        </dl>
                        <div class="mt-4">
                            <a href="{{ route('payments.proof', $latestPayment) }}" target="_blank" rel="noopener"
                               class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                                Lihat Bukti Pembayaran Saya &rarr;
                            </a>
                        </div>
                    @endif
                @endif
            </section>
        </div>

        {{-- Kolom Samping: Pengumuman --}}
        <aside class="lg:col-span-4 space-y-5">
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Pengumuman Gym</h2>
                <p class="mt-1 text-xs text-slate-500">Informasi terbaru dari pengelola ApexFit Gym.</p>

                @if ($announcements->isEmpty())
                    <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                        Belum ada pengumuman yang dipublikasikan saat ini.
                    </div>
                @else
                    <div class="mt-4 space-y-4">
                        @foreach ($announcements as $announcement)
                            <article class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="rounded-full bg-slate-900 px-2.5 py-0.5 font-semibold text-lime-400">
                                        {{ $announcement->category }}
                                    </span>
                                    <time class="text-slate-500" datetime="{{ $announcement->published_at?->toDateString() }}">
                                        {{ $announcement->published_at?->translatedFormat('d M Y') }}
                                    </time>
                                </div>
                                <h3 class="mt-2.5 text-sm font-bold text-slate-900">{{ $announcement->title }}</h3>
                                <p class="mt-1.5 text-xs leading-relaxed text-slate-600 whitespace-pre-line">{{ $announcement->content }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </aside>
    </div>
</div>
@endsection
