<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('public.news.index', [
            'announcements' => Announcement::published()->where('is_public', true)->latest('published_at')->paginate(10),
        ]);
    }

    public function show(Announcement $announcement): View
    {
        abort_unless($announcement->is_public && $announcement->published_at?->isPast(), 404);

        return view('public.news.show', ['announcement' => $announcement]);
    }
}
