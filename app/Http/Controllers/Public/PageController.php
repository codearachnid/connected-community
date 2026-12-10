<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Filament\Facades\Filament;
use Illuminate\View\View;

class PageController extends Controller
{
    /** Published pages are public; drafts are a preview for community managers and a 404 for everyone else. */
    public function __invoke(Page $page): View
    {
        abort_unless($page->isPublished() || auth()->user()?->canAccessPanel(Filament::getPanel('community')), 404);

        return view('pages.show', ['page' => $page]);
    }
}
