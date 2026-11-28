<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ApexFit Gym — Pendaftaran Anggota Gym')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-zinc-950 text-zinc-100 antialiased flex flex-col">
    <header class="sticky top-0 z-40 border-b border-zinc-800/80 bg-zinc-950/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-lg font-extrabold tracking-tight text-white">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-lime-400 text-zinc-950">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.5 6.5v11M17.5 6.5v11M3 9.5v5M21 9.5v5M6.5 12h11" />
                    </svg>
                </span>
                <span>ApexFit <span class="text-lime-400">Gym</span></span>
            </a>

            <nav class="hidden items-center gap-6 text-sm font-medium text-zinc-300 md:flex" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}#fasilitas" class="hover:text-lime-400 transition">Fasilitas & Video</a>
                <a href="{{ route('home') }}#paket" class="hover:text-lime-400 transition">Paket Member</a>
                <a href="{{ route('home') }}#pengumuman" class="hover:text-lime-400 transition">Pengumuman</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('member.dashboard') }}"
                       class="inline-flex items-center rounded-lg bg-lime-400 px-4 py-2 text-sm font-bold text-zinc-950 hover:bg-lime-300 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg border border-zinc-700 px-3.5 py-2 text-sm font-semibold text-zinc-200 hover:border-zinc-500 hover:text-white transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="rounded-lg bg-lime-400 px-4 py-2 text-sm font-bold text-zinc-950 hover:bg-lime-300 transition">
                        Daftar Akun
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if (session('success'))
            <div class="mx-auto mt-6 max-w-6xl px-4 sm:px-6" role="status">
                <div class="flex items-start gap-3 rounded-xl border border-lime-400/40 bg-lime-400/10 p-4 text-sm text-lime-200">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-lime-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mx-auto mt-6 max-w-6xl px-4 sm:px-6" role="alert">
                <div class="flex items-start gap-3 rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-rose-200">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-rose-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                    <div>
                        <p class="font-semibold">{{ session('error') }}</p>
                        @if (session('status_link'))
                            <a href="{{ session('status_link') }}" class="mt-1 inline-block font-semibold text-lime-400 underline hover:text-lime-300">
                                Lihat halaman status pendaftaran akun &rarr;
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-zinc-800 bg-zinc-950 py-8 text-sm text-zinc-400">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 sm:flex-row sm:px-6">
            <p>&copy; {{ date('Y') }} ApexFit Gym. Sistem Informasi Pendaftaran Anggota Gym.</p>
            <div class="flex items-center gap-5">
                <a href="{{ route('register') }}" class="hover:text-lime-400 transition">Daftar Akun</a>
                <a href="{{ route('login') }}" class="hover:text-lime-400 transition">Login</a>
            </div>
        </div>
    </footer>
</body>
</html>
