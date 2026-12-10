<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Event;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('public.home', [
            'events' => Event::published()->upcoming()->with('location')->limit(4)->get(),
            'announcements' => Announcement::published()->where('is_public', true)->latest('published_at')->limit(3)->get(),
        ]);
    }
}
