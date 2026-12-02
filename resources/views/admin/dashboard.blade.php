@extends('layouts.dashboard')

@section('title', 'Dashboard Admin — ApexFit Gym')

@section('content')
<div class="space-y-8">
    {{-- Header & Ringkasan Antrean --}}
    <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Dashboard Verifikasi Admin</h1>
            <p class="mt-1 text-sm text-slate-600">
                Kelola antrean verifikasi akun, pendaftaran member, pembayaran, serta pengumuman gym.
            </p>
        </div>
        <a href="{{ route('admin.announcements.create') }}"
           class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-lime-400 hover:bg-slate-800 transition">
            + Buat Pengumuman
        </a>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4" aria-label="Ringkasan antrean">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Akun Menunggu</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['pending_accounts'] }}</p>
            <a href="#antrean-akun" class="mt-2 inline-block text-xs font-semibold text-slate-700 underline hover:text-slate-900">Lihat antrean akun &rarr;</a>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Pengajuan Member</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['pending_applications'] }}</p>
            <a href="#antrean-pengajuan" class="mt-2 inline-block text-xs font-semibold text-slate-700 underline hover:text-slate-900">Lihat antrean member &rarr;</a>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Pembayaran Menunggu</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['pending_payments'] }}</p>
            <a href="#antrean-pembayaran" class="mt-2 inline-block text-xs font-semibold text-slate-700 underline hover:text-slate-900">Lihat antrean bayar &rarr;</a>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Member Aktif</p>
            <p class="mt-2 text-3xl font-extrabold text-emerald-700">{{ $stats['active_members'] }}</p>
            <p class="mt-2 text-xs text-slate-500">Keanggotaan terverifikasi</p>
        </div>
    </section>

    {{-- 1. Antrean Verifikasi Akun --}}
    <section id="antrean-akun" class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-slate-200 px-6 py-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">1. Antrean Verifikasi Akun</h2>
                <p class="text-xs text-slate-500">Buka detail calon member sebelum menyetujui atau menolak akun.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ route('admin.dashboard') }}#antrean-akun" class="flex items-center gap-2">
                    <input type="hidden" name="search_application" value="{{ $searchApplication }}">
                    <input type="hidden" name="search_payment" value="{{ $searchPayment }}">
                    <input type="hidden" name="search_announcement" value="{{ $searchAnnouncement }}">
                    <label for="search_account" class="sr-only">Cari akun</label>
                    <input id="search_account" name="search_account" type="search" value="{{ $searchAccount }}"
                           placeholder="Cari nama, email, atau HP..."
                           class="w-48 sm:w-56 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
                    <button type="submit"
                            class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-bold text-lime-400 hover:bg-slate-800 transition">
                        Cari
                    </button>
                    @if ($searchAccount !== '')
                        <a href="{{ route('admin.dashboard', array_filter(['search_application' => $searchApplication, 'search_payment' => $searchPayment, 'search_announcement' => $searchAnnouncement])) }}#antrean-akun"
                           class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                            Reset
                        </a>
                    @endif
                </form>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">{{ $accounts->total() }} data</span>
            </div>
        </div>

        @if ($accounts->isEmpty())
            <div class="p-6 text-sm text-slate-600">
                {{ $searchAccount !== '' ? 'Tidak ada akun yang cocok dengan pencarian "' . $searchAccount . '".' : 'Belum ada pendaftaran akun calon member.' }}
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-6 py-3">Nama &amp; Email</th>
                            <th class="px-6 py-3">Tanggal Daftar</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($accounts as $account)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-900">{{ $account->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $account->email }} &middot; {{ $account->phone ?? '-' }}</p>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $account->created_at->translatedFormat('d M Y, H:i') }}</td>
                                <td class="px-6 py-4">
                                    <x-status-badge :status="$account->account_status" :label="$account->accountStatusLabel()" />
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.accounts.show', $account) }}"
                                       class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-bold text-slate-800 hover:bg-slate-100 transition">
                                        Buka Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($accounts->hasPages())
                <div class="border-t border-slate-200 bg-slate-50 px-6 py-3">
                    {{ $accounts->links() }}
                </div>
            @endif
        @endif
    </section>

    {{-- 2. Antrean Pendaftaran Member --}}
    <section id="antrean-pengajuan" class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-slate-200 px-6 py-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">2. Antrean Pengajuan Pendaftaran Member</h2>
                <p class="text-xs text-slate-500">Tinjau paket, data kontak, dan tujuan latihan sebelum memutuskan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ route('admin.dashboard') }}#antrean-pengajuan" class="flex items-center gap-2">
                    <input type="hidden" name="search_account" value="{{ $searchAccount }}">
                    <input type="hidden" name="search_payment" value="{{ $searchPayment }}">
                    <input type="hidden" name="search_announcement" value="{{ $searchAnnouncement }}">
                    <label for="search_application" class="sr-only">Cari pengajuan member</label>
                    <input id="search_application" name="search_application" type="search" value="{{ $searchApplication }}"
                           placeholder="Cari nama, email, atau paket..."
                           class="w-48 sm:w-56 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
                    <button type="submit"
                            class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-bold text-lime-400 hover:bg-slate-800 transition">
                        Cari
                    </button>
                    @if ($searchApplication !== '')
                        <a href="{{ route('admin.dashboard', array_filter(['search_account' => $searchAccount, 'search_payment' => $searchPayment, 'search_announcement' => $searchAnnouncement])) }}#antrean-pengajuan"
                           class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                            Reset
                        </a>
                    @endif
                </form>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">{{ $applications->total() }} data</span>
            </div>
        </div>

        @if ($applications->isEmpty())
            <div class="p-6 text-sm text-slate-600">
                {{ $searchApplication !== '' ? 'Tidak ada pengajuan member yang cocok dengan pencarian "' . $searchApplication . '".' : 'Belum ada pengajuan pendaftaran member.' }}
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-6 py-3">Calon Member</th>
                            <th class="px-6 py-3">Paket</th>
                            <th class="px-6 py-3">Tanggal Pengajuan</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($applications as $app)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-900">{{ $app->user->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $app->user->email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900">{{ $app->package_name }}</p>
                                    <p class="text-xs text-slate-500">Rp {{ number_format($app->package_price, 0, ',', '.') }}</p>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $app->created_at->translatedFormat('d M Y, H:i') }}</td>
                                <td class="px-6 py-4">
                                    <x-status-badge :status="$app->status" :label="$app->statusLabel()" />
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.applications.show', $app) }}"
                                       class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-bold text-slate-800 hover:bg-slate-100 transition">
                                        Buka Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($applications->hasPages())
                <div class="border-t border-slate-200 bg-slate-50 px-6 py-3">
                    {{ $applications->links() }}
                </div>
            @endif
        @endif
    </section>

    {{-- 3. Antrean Verifikasi Pembayaran --}}
    <section id="antrean-pembayaran" class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-slate-200 px-6 py-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">3. Antrean Konfirmasi Pembayaran</h2>
                <p class="text-xs text-slate-500">Periksa nominal, metode, dan bukti bayar sebelum mengaktifkan keanggotaan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ route('admin.dashboard') }}#antrean-pembayaran" class="flex items-center gap-2">
                    <input type="hidden" name="search_account" value="{{ $searchAccount }}">
                    <input type="hidden" name="search_application" value="{{ $searchApplication }}">
                    <input type="hidden" name="search_announcement" value="{{ $searchAnnouncement }}">
                    <label for="search_payment" class="sr-only">Cari pembayaran</label>
                    <input id="search_payment" name="search_payment" type="search" value="{{ $searchPayment }}"
                           placeholder="Cari member, pengirim, metode..."
                           class="w-48 sm:w-56 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
                    <button type="submit"
                            class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-bold text-lime-400 hover:bg-slate-800 transition">
                        Cari
                    </button>
                    @if ($searchPayment !== '')
                        <a href="{{ route('admin.dashboard', array_filter(['search_account' => $searchAccount, 'search_application' => $searchApplication, 'search_announcement' => $searchAnnouncement])) }}#antrean-pembayaran"
                           class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                            Reset
                        </a>
                    @endif
                </form>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">{{ $payments->total() }} data</span>
            </div>
        </div>

        @if ($payments->isEmpty())
            <div class="p-6 text-sm text-slate-600">
                {{ $searchPayment !== '' ? 'Tidak ada pembayaran yang cocok dengan pencarian "' . $searchPayment . '".' : 'Belum ada konfirmasi pembayaran yang masuk.' }}
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-6 py-3">Member &amp; Paket</th>
                            <th class="px-6 py-3">Nominal &amp; Metode</th>
                            <th class="px-6 py-3">Tanggal Kirim</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($payments as $payment)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-900">{{ $payment->user->name }}</p>
                                    <p class="text-xs text-slate-500">Paket {{ $payment->memberApplication->package_name }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                                    <p class="text-xs text-slate-500">{{ $payment->payment_method }} &middot; {{ $payment->sender_name }}</p>
                                </td>
                                <td class="px-6 py-4 text-slate-600">{{ $payment->created_at->translatedFormat('d M Y, H:i') }}</td>
                                <td class="px-6 py-4">
                                    <x-status-badge :status="$payment->status" :label="$payment->statusLabel()" />
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.payments.show', $payment) }}"
                                       class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-bold text-slate-800 hover:bg-slate-100 transition">
                                        Buka Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($payments->hasPages())
                <div class="border-t border-slate-200 bg-slate-50 px-6 py-3">
                    {{ $payments->links() }}
                </div>
            @endif
        @endif
    </section>

    {{-- 4. Kelola Pengumuman (CRUD) --}}
    <section id="kelola-pengumuman" class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-slate-200 px-6 py-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">4. Kelola Pengumuman</h2>
                <p class="text-xs text-slate-500">Tambah, ubah, atau hapus pengumuman untuk calon member dan halaman publik.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ route('admin.dashboard') }}#kelola-pengumuman" class="flex items-center gap-2">
                    <input type="hidden" name="search_account" value="{{ $searchAccount }}">
                    <input type="hidden" name="search_application" value="{{ $searchApplication }}">
                    <input type="hidden" name="search_payment" value="{{ $searchPayment }}">
                    <label for="search_announcement" class="sr-only">Cari pengumuman</label>
                    <input id="search_announcement" name="search_announcement" type="search" value="{{ $searchAnnouncement }}"
                           placeholder="Cari judul atau kategori..."
                           class="w-48 sm:w-56 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-900 focus:border-slate-900 focus:outline-none">
                    <button type="submit"
                            class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-bold text-lime-400 hover:bg-slate-800 transition">
                        Cari
                    </button>
                    @if ($searchAnnouncement !== '')
                        <a href="{{ route('admin.dashboard', array_filter(['search_account' => $searchAccount, 'search_application' => $searchApplication, 'search_payment' => $searchPayment])) }}#kelola-pengumuman"
                           class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-100">
                            Reset
                        </a>
                    @endif
                </form>
                <a href="{{ route('admin.announcements.create') }}"
                   class="inline-flex items-center rounded-lg bg-slate-900 px-3.5 py-2 text-xs font-bold text-lime-400 hover:bg-slate-800 transition">
                    + Tambah Pengumuman
                </a>
            </div>
        </div>

        @if ($announcements->isEmpty())
            <div class="p-6 text-sm text-slate-600">
                {{ $searchAnnouncement !== '' ? 'Tidak ada pengumuman yang cocok dengan pencarian "' . $searchAnnouncement . '".' : 'Belum ada pengumuman. Klik tombol "+ Tambah Pengumuman" untuk membuat baru.' }}
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-6 py-3">Judul</th>
                            <th class="px-6 py-3">Kategori</th>
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($announcements as $announcement)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-900">{{ $announcement->title }}</p>
                                    <p class="text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($announcement->content, 70) }}</p>
                                </td>
                                <td class="px-6 py-4 text-slate-700">{{ $announcement->category }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $announcement->created_at->translatedFormat('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    <x-status-badge :status="$announcement->is_published ? 'published' : 'pending'"
                                                    :label="$announcement->is_published ? 'Dipublikasikan' : 'Draf'" />
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.announcements.edit', $announcement) }}"
                                           class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-bold text-slate-800 hover:bg-slate-100 transition">
                                            Ubah
                                        </a>
                                        <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}"
                                              onsubmit="return confirm('Hapus pengumuman ini secara permanen?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg border border-rose-300 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($announcements->hasPages())
                <div class="border-t border-slate-200 bg-slate-50 px-6 py-3">
                    {{ $announcements->links() }}
                </div>
            @endif
        @endif
    </section>
</div>
@endsection
