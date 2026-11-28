@extends('layouts.public')

@section('title', 'Login — ApexFit Gym')

@section('content')
<section class="mx-auto max-w-lg px-4 py-12 sm:px-6">
    <div class="rounded-2xl border border-zinc-800 bg-zinc-900 p-6 sm:p-8 shadow-xl">
        <h1 class="text-2xl font-extrabold text-white">Masuk ke ApexFit Gym</h1>
        <p class="mt-2 text-sm text-zinc-400">
            Masuk sebagai calon member (dengan akun yang sudah disetujui) atau sebagai admin.
        </p>

        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-rose-200" role="alert">
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-zinc-200">Alamat Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                       class="mt-1.5 w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-lime-400 focus:outline-none"
                       placeholder="nama@email.com">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-zinc-200">Kata Sandi</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="mt-1.5 w-full rounded-xl border border-zinc-700 bg-zinc-950 px-4 py-2.5 text-sm text-white placeholder-zinc-500 focus:border-lime-400 focus:outline-none"
                       placeholder="Masukkan kata sandi">
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-sm text-zinc-300">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-zinc-700 bg-zinc-950 text-lime-400 focus:ring-lime-400">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full rounded-xl bg-lime-400 px-5 py-3 text-sm font-extrabold text-zinc-950 hover:bg-lime-300 transition">
                Masuk
            </button>
        </form>

        <div class="mt-6 rounded-xl border border-zinc-800 bg-zinc-950 p-4 text-xs text-zinc-400 space-y-1">
            <p class="font-semibold text-zinc-200">Akun Demo (kata sandi: <code class="text-lime-400">password123</code>):</p>
            <p>Admin: <code class="text-zinc-200">admin@apexfit.test</code></p>
            <p>Member Disetujui: <code class="text-zinc-200">budi.member@apexfit.test</code></p>
            <p>Member Aktif: <code class="text-zinc-200">nadia.aktif@apexfit.test</code></p>
        </div>

        <p class="mt-6 text-center text-sm text-zinc-400">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="font-semibold text-lime-400 hover:text-lime-300">Daftar Akun</a>
        </p>
    </div>
</section>
@endsection
