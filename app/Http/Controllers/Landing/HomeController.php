<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        $events = Event::with('category')
            ->where('status', 'active')
            ->where('event_date', '>=', now()->toDateString())
            ->orderBy('event_date', 'asc')
            ->take(6)
            ->get();

        $featuredEvent = Event::with('category')
            ->where('status', 'active')
            ->where('event_date', '>=', now()->toDateString())
            ->orderBy('event_date', 'asc')
            ->first();

        $totalEvents = Event::count();
        $totalQuota  = Event::sum('quota') + Event::sum('vip_quota');

        return view('landing.home', compact(
            'events',
            'categories',
            'featuredEvent',
            'totalEvents',
            'totalQuota'
        ));
    }

    public function show(string $id)
    {
        $event = Event::with('category')->findOrFail($id);
        return view('landing.eventshow', compact('event'));
    }
}