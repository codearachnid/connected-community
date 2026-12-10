<?php

namespace App\Http\Controllers\Public;

use App\Enums\EventCategory;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $category = EventCategory::tryFrom((string) $request->query('category'));

        return view('public.events.index', [
            'events' => Event::published()->upcoming()
                ->when($category, fn ($query) => $query->where('category', $category))
                ->with('location')
                ->paginate(12)
                ->withQueryString(),
            'categories' => EventCategory::cases(),
            'category' => $category,
        ]);
    }

    public function show(Event $event): View
    {
        abort_unless($event->published_at?->isPast(), 404);

        return view('public.events.show', ['event' => $event->load('location')]);
    }
}
