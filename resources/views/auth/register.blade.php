@extends('layouts.public')

@section('title', 'Daftar Akun — ApexFit Gym')

@section('content')
<section class="mx-auto max-w-lg px-4 py-12 sm:px-6">
    <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6 sm:p-8 shadow-xl">
        <span class="text-xs font-bold uppercase tracking-wider text-lime-400">Tahap 1 dari 3</span>
        <h1 class="mt-2 text-2xl font-extrabold text-white">Daftar Akun Calon Member</h1>
        <p class="mt-2 text-sm text-zinc-400">
            Setelah mendaftar, Anda akan memperoleh tautan acak untuk memantau persetujuan akun oleh admin sebelum login.
        </p>

        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-rose-200" role="alert">
                <p class="font-bold">Periksa kembali input Anda:</p>
                <ul class="mt-1 list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-zinc-200">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"
                       class="mt-1.5 w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-lime-400 focus:outline-none"
                       placeholder="Contoh: Andi Wijaya">
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-zinc-200">Alamat Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                       class="mt-1.5 w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-lime-400 focus:outline-none"
                       placeholder="nama@email.com">
            </div>

            <div>
                <label for="phone" class="block text-sm font-semibold text-zinc-200">Nomor Telepon / WhatsApp</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}" required autocomplete="tel"
                       class="mt-1.5 w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-lime-400 focus:outline-none"
                       placeholder="0812xxxxxxxx">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-zinc-200">Kata Sandi</label>
                <input id="password" name="password" type="password" required autocomplete="new-password"
                       class="mt-1.5 w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-lime-400 focus:outline-none"
                       placeholder="Minimal 8 karakter">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-zinc-200">Konfirmasi Kata Sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                       class="mt-1.5 w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-lime-400 focus:outline-none"
                       placeholder="Ulangi kata sandi">
            </div>

            <button type="submit"
                    class="mt-2 w-full rounded-xl bg-lime-400 px-5 py-3 text-sm font-extrabold text-zinc-950 hover:bg-lime-300 transition">
                Daftar Akun Sekarang
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-zinc-400">
            Sudah punya akun yang disetujui?
            <a href="{{ route('login') }}" class="font-semibold text-lime-400 hover:text-lime-300">Masuk di sini</a>
        </p>
    </div>
</section>
@endsection
