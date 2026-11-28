@extends('layouts.public')

@section('title', 'ApexFit Gym — Latihan Terarah, Keanggotaan Terverifikasi')

@section('content')
    {{-- Hero Section --}}
    <section class="relative overflow-hidden border-b border-zinc-800/80">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-14 sm:px-6 lg:grid-cols-12 lg:py-20">
            <div class="lg:col-span-6 space-y-6">
                <span class="inline-flex items-center gap-2 rounded-full border border-lime-400/30 bg-lime-400/10 px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-lime-300">
                    Pendaftaran Member Online
                </span>
                <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl leading-tight">
                    Bangun Kekuatanmu di <span class="text-lime-400">ApexFit Gym</span>
                </h1>
                <p class="max-w-xl text-base leading-relaxed text-zinc-300 sm:text-lg">
                    Daftar akun, ajukan keanggotaan, dan konfirmasi pembayaran secara online dengan alur verifikasi transparan hingga kartu member Anda aktif.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-lime-400 px-6 py-3.5 text-sm font-extrabold text-zinc-950 shadow-lg shadow-lime-400/20 hover:bg-lime-300 transition">
                        Daftar Akun
                    </a>
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-zinc-700 bg-zinc-900 px-6 py-3.5 text-sm font-semibold text-zinc-100 hover:border-zinc-500 hover:bg-zinc-800 transition">
                        Masuk ke Dashboard
                    </a>
                </div>

                <dl class="grid grid-cols-3 gap-4 border-t border-zinc-800 pt-6 text-left">
                    <div>
                        <dt class="text-xs text-zinc-400">Jam Operasional</dt>
                        <dd class="mt-1 text-sm font-bold text-white">06.00 – 22.00 WIB</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-zinc-400">Verifikasi</dt>
                        <dd class="mt-1 text-sm font-bold text-white">3 Tahap Jelas</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-zinc-400">Zona Latihan</dt>
                        <dd class="mt-1 text-sm font-bold text-white">Beban, Kardio, Turf</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900 shadow-2xl">
                    <img src="{{ asset('images/gym-hero.jpg') }}"
                         alt="Atlet berlatih angkat beban di ruang latihan utama ApexFit Gym dengan pencahayaan modern"
                         class="aspect-video w-full object-cover" />
                </div>
            </div>
        </div>
    </section>

    {{-- Alur 3 Tahap --}}
    <section class="border-b border-zinc-800/80 bg-zinc-900/40 py-14 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="max-w-2xl">
                <h2 class="text-2xl font-bold text-white sm:text-3xl">Alur Pendaftaran Anggota</h2>
                <p class="mt-2 text-sm text-zinc-400 sm:text-base">
                    Setiap tahap dipantau secara terpisah agar Anda selalu mengetahui posisi pengajuan Anda.
                </p>
            </div>

            <div class="mt-8 grid gap-5 md:grid-cols-3">
                <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-lime-400 text-sm font-extrabold text-zinc-950">1</span>
                    <h3 class="mt-4 text-lg font-bold text-white">Akun</h3>
                    <p class="mt-2 text-sm text-zinc-400">
                        Buat akun baru dan pantau status verifikasi admin melalui tautan acak khusus yang Anda terima.
                    </p>
                </div>
                <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-lime-400 text-sm font-extrabold text-zinc-950">2</span>
                    <h3 class="mt-4 text-lg font-bold text-white">Pendaftaran Member</h3>
                    <p class="mt-2 text-sm text-zinc-400">
                        Setelah akun disetujui, login ke dashboard dan lengkapi formulir paket keanggotaan pilihan Anda.
                    </p>
                </div>
                <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-lime-400 text-sm font-extrabold text-zinc-950">3</span>
                    <h3 class="mt-4 text-lg font-bold text-white">Pembayaran</h3>
                    <p class="mt-2 text-sm text-zinc-400">
                        Unggah bukti pembayaran setelah pengajuan disetujui. Keanggotaan langsung aktif begitu pembayaran diverifikasi.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Multimedia: Foto Fasilitas & Video Latihan --}}
    <section id="fasilitas" class="border-b border-zinc-800/80 py-14 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-wider text-lime-400">Fasilitas &amp; Suasana Latihan</span>
                <h2 class="mt-2 text-2xl font-bold text-white sm:text-3xl">Kenali Area Latihan Kami</h2>
                <p class="mt-2 text-sm text-zinc-400 sm:text-base">
                    Lihat gambaran langsung area latihan beban, zona kardio, dan ruang fungsional ApexFit Gym melalui galeri foto dan video berikut.
                </p>
            </div>

            <div class="mt-8 grid gap-6 lg:grid-cols-2">
                <figure class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900">
                    <img src="{{ asset('images/gym-facility.jpg') }}"
                         alt="Area lantai latihan ApexFit Gym yang dilengkapi mesin kardio, rak dumbbell, dan zona functional turf"
                         class="aspect-video w-full object-cover" />
                    <figcaption class="p-5">
                        <h3 class="text-base font-bold text-white">Zona Beban, Kardio &amp; Functional Turf</h3>
                        <p class="mt-1 text-sm text-zinc-400">
                            Peralatan terkalibrasi rutin dengan sirkulasi udara sejuk dan area latihan luas untuk pemula maupun atlet.
                        </p>
                    </figcaption>
                </figure>

                <figure class="overflow-hidden rounded-2xl border border-zinc-800 bg-zinc-900">
                    <video controls preload="metadata" poster="{{ asset('images/gym-facility.jpg') }}"
                           class="aspect-video w-full bg-black object-cover"
                           aria-label="Video tur fasilitas dan suasana latihan di ApexFit Gym">
                        <source src="{{ asset('videos/gym-tour.mp4') }}" type="video/mp4">
                        Browser Anda tidak mendukung pemutar video HTML5.
                    </video>
                    <figcaption class="p-5">
                        <h3 class="text-base font-bold text-white">Video Tur Fasilitas &amp; Latihan</h3>
                        <p class="mt-1 text-sm text-zinc-400">
                            Tekan tombol putar untuk melihat cuplikan ruang latihan utama dan perlengkapan yang tersedia bagi anggota aktif.
                        </p>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- Paket Keanggotaan --}}
    <section id="paket" class="border-b border-zinc-800/80 bg-zinc-900/40 py-14 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-lime-400">Pilihan Paket</span>
                    <h2 class="mt-2 text-2xl font-bold text-white sm:text-3xl">Paket Keanggotaan Transparan</h2>
                </div>
                <a href="{{ route('register') }}" class="text-sm font-semibold text-lime-400 hover:text-lime-300">
                    Daftar akun untuk memilih paket &rarr;
                </a>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach ($packages as $name => $info)
                    <div class="flex flex-col justify-between rounded-2xl border {{ $name === 'Triwulan' ? 'border-lime-400/70 bg-zinc-900' : 'border-zinc-800 bg-zinc-900/80' }} p-6">
                        <div>
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-bold text-white">{{ $name }}</h3>
                                @if ($name === 'Triwulan')
                                    <span class="rounded-full bg-lime-400 px-2.5 py-0.5 text-xs font-bold text-zinc-950">Populer</span>
                                @endif
                            </div>
                            <p class="mt-4 text-3xl font-extrabold text-lime-400">
                                Rp {{ number_format($info['price'], 0, ',', '.') }}
                            </p>
                            <p class="mt-1 text-xs text-zinc-400">Durasi {{ $info['duration_months'] }} bulan</p>
                            <p class="mt-4 text-sm text-zinc-300">{{ $info['description'] }}</p>
                        </div>

                        <a href="{{ route('register') }}"
                           class="mt-6 inline-flex w-full items-center justify-center rounded-xl {{ $name === 'Triwulan' ? 'bg-lime-400 text-zinc-950 hover:bg-lime-300' : 'border border-zinc-700 text-white hover:border-lime-400' }} px-4 py-2.5 text-sm font-bold transition">
                            Daftar Akun
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Pengumuman Terbaru --}}
    <section id="pengumuman" class="py-14 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <h2 class="text-2xl font-bold text-white sm:text-3xl">Pengumuman Gym Terbaru</h2>
            <p class="mt-2 text-sm text-zinc-400">Informasi jadwal kelas, pemeliharaan alat, dan panduan anggota.</p>

            @if ($announcements->isEmpty())
                <div class="mt-6 rounded-2xl border border-zinc-800 bg-zinc-900 p-6 text-sm text-zinc-400">
                    Belum ada pengumuman yang dipublikasikan saat ini.
                </div>
            @else
                <div class="mt-6 grid gap-5 md:grid-cols-3">
                    @foreach ($announcements as $announcement)
                        <article class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="rounded-full bg-lime-400/15 px-2.5 py-0.5 font-semibold text-lime-300">
                                    {{ $announcement->category }}
                                </span>
                                <time class="text-zinc-400" datetime="{{ $announcement->published_at?->toDateString() }}">
                                    {{ $announcement->published_at?->translatedFormat('d M Y') }}
                                </time>
                            </div>
                            <h3 class="mt-3 text-base font-bold text-white">{{ $announcement->title }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-zinc-400">
                                {{ \Illuminate\Support\Str::limit($announcement->content, 130) }}
                            </p>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
