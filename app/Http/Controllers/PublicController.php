<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\MemberApplication;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(): View
    {
        $packages = MemberApplication::PACKAGES;
        $announcements = Announcement::query()
            ->where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.home', compact('packages', 'announcements'));
    }
}
