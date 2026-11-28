@extends('layouts.dashboard')

@section('title', 'Ubah Pengumuman — Admin ApexFit Gym')

@section('content')
<div class="max-w-2xl space-y-6">
    <div>
        <a href="{{ route('admin.dashboard') }}#kelola-pengumuman" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Dashboard Admin
        </a>
        <h1 class="mt-2 text-2xl font-extrabold text-slate-900">Ubah Pengumuman</h1>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-semibold text-slate-800">Judul Pengumuman</label>
                <input id="title" name="title" type="text" required value="{{ old('title', $announcement->title) }}"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
            </div>

            <div>
                <label for="category" class="block text-sm font-semibold text-slate-800">Kategori</label>
                <select id="category" name="category" required
                        class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(old('category', $announcement->category) === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="content" class="block text-sm font-semibold text-slate-800">Isi Pengumuman</label>
                <textarea id="content" name="content" rows="5" required
                          class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none">{{ old('content', $announcement->content) }}</textarea>
            </div>

            <div class="flex items-center gap-2.5">
                <input id="is_published" name="is_published" type="checkbox" value="1" @checked(old('is_published', $announcement->is_published))
                       class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-900">
                <label for="is_published" class="text-sm font-medium text-slate-800">Publikasikan ke halaman publik &amp; dashboard member</label>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-lime-400 hover:bg-slate-800 transition">
                    Perbarui Pengumuman
                </button>
                <a href="{{ route('admin.dashboard') }}#kelola-pengumuman"
                   class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                    Batal
                </a>
            </div>
        </form>
    </section>
</div>
@endsection
