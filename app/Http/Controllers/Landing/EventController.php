<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        if ($request->category_id) {
            $events = Event::with('category')
                ->where('status', 'active')
                ->where('event_date', '>=', now()->toDateString())
                ->where('category_id', $request->category_id)
                ->orderBy('event_date', 'asc')
                ->paginate(6);
        } else {
            $events = Event::with('category')
                ->where('status', 'active')
                ->where('event_date', '>=', now()->toDateString())
                ->orderBy('event_date', 'asc')
                ->paginate(6);
        }

        return view('landing.event', compact('events', 'categories'));
    }
}