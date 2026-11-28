<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminAnnouncementController extends Controller
{
    public function create(): View
    {
        $categories = Announcement::CATEGORIES;

        return view('admin.announcements.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', Rule::in(Announcement::CATEGORIES)],
            'content' => ['required', 'string', 'min:10'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'category.required' => 'Kategori pengumuman wajib dipilih.',
            'content.required' => 'Isi pengumuman wajib diisi.',
            'content.min' => 'Isi pengumuman minimal 10 karakter.',
        ]);

        $isPublished = $request->boolean('is_published');

        Announcement::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'content' => $validated['content'],
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
        ]);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'pengumuman'])
            ->with('success', 'Pengumuman baru berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        $categories = Announcement::CATEGORIES;

        return view('admin.announcements.edit', compact('announcement', 'categories'));
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'category' => ['required', Rule::in(Announcement::CATEGORIES)],
            'content' => ['required', 'string', 'min:10'],
            'is_published' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'category.required' => 'Kategori pengumuman wajib dipilih.',
            'content.required' => 'Isi pengumuman wajib diisi.',
            'content.min' => 'Isi pengumuman minimal 10 karakter.',
        ]);

        $isPublished = $request->boolean('is_published');

        $announcement->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'content' => $validated['content'],
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($announcement->published_at ?? now()) : null,
        ]);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'pengumuman'])
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()
            ->route('admin.dashboard', ['tab' => 'pengumuman'])
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}
