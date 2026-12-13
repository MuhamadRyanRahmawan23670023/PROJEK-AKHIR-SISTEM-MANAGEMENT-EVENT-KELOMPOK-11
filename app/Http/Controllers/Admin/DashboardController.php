<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEvents     = Event::count();
        $totalCategories = Category::count();
        $activeEvents    = Event::where('status', 'active')->count();
        $totalQuota      = Event::sum('quota') + Event::sum('vip_quota');
        $latestEvents    = Event::with('category')->latest()->take(5)->get();
        $categoriesChart = Category::withCount('events')->get();

        return view('admin.index', compact(
            'totalEvents',
            'totalCategories',
            'activeEvents',
            'totalQuota',
            'latestEvents',
            'categoriesChart'
        ));
    }
}