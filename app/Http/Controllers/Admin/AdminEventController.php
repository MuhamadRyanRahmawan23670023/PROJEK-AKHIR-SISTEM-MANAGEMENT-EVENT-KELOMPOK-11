<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class AdminEventController extends Controller
{
    public function index()
    {
        $events = Event::with('category')->latest()->get();
        return view('admin.event', compact('events'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.eventcreate', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'poster'      => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'title'       => 'required|min:3',
            'category_id' => 'required|exists:categories,id',
            'event_date'  => 'required|date|after_or_equal:today',
            'event_time'  => 'required',
            'end_time'    => 'nullable',
            'location'    => 'required',
            'event_type'  => 'required',
            'organizer'   => 'required',
            'price'       => 'required|numeric',
            'quota'       => 'required|numeric',
            'vip_price'   => 'nullable|numeric',
            'vip_quota'   => 'nullable|numeric',
            'description' => 'required',
        ]);

        $poster = $request->file('poster');
        $poster->storeAs('eventposter', $poster->hashName());

        Event::create([
            'poster'      => $poster->hashName(),
            'title'       => $request->title,
            'category_id' => $request->category_id,
            'event_date'  => $request->event_date,
            'event_time'  => $request->event_time,
            'end_time'    => $request->end_time,
            'location'    => $request->location,
            'event_type'  => $request->event_type,
            'organizer'   => $request->organizer,
            'price'       => $request->price ?? 0,
            'quota'       => $request->quota,
            'vip_price'   => $request->vip_price,
            'vip_quota'   => $request->vip_quota,
            'description' => $request->description,
            'status'      => 'active',
        ]);

        return redirect()->route('admin.event')->with(['success' => 'Data Event Berhasil Disimpan']);
    }

    public function show(string $id)
    {
        $event = Event::with('category')->findOrFail($id);
        return view('admin.eventshow', compact('event'));
    }

    public function edit(string $id)
    {
        $event = Event::findOrFail($id);
        $categories = Category::all();
        return view('admin.eventedit', compact('event', 'categories'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'poster'      => 'image|mimes:jpeg,jpg,png|max:2048',
            'title'       => 'required|min:3',
            'category_id' => 'required|exists:categories,id',
            'event_date'  => 'required|date|after_or_equal:today',
            'event_time'  => 'required',
            'end_time'    => 'nullable',
            'location'    => 'required',
            'event_type'  => 'required',
            'organizer'   => 'required',
            'price'       => 'required|numeric',
            'quota'       => 'required|numeric',
            'vip_price'   => 'nullable|numeric',
            'vip_quota'   => 'nullable|numeric',
            'description' => 'required',
            'status'      => 'required',
        ]);

        $event = Event::findOrFail($id);

        if ($request->hasFile('poster')) 
        {
            Storage::delete('eventposter/' . $event->poster);

            $poster = $request->file('poster');
            $poster->storeAs('eventposter', $poster->hashName());

            $event->update([
                'poster'      => $poster->hashName(),
                'title'       => $request->title,
                'category_id' => $request->category_id,
                'event_date'  => $request->event_date,
                'event_time'  => $request->event_time,
                'end_time'    => $request->end_time,
                'location'    => $request->location,
                'event_type'  => $request->event_type,
                'organizer'   => $request->organizer,
                'price'       => $request->price,
                'quota'       => $request->quota,
                'vip_price'   => $request->vip_price,
                'vip_quota'   => $request->vip_quota,
                'description' => $request->description,
                'status'      => $request->status,
            ]);
        } 
        else 
        {
            $event->update([
                'title'       => $request->title,
                'category_id' => $request->category_id,
                'event_date'  => $request->event_date,
                'event_time'  => $request->event_time,
                'end_time'    => $request->end_time,
                'location'    => $request->location,
                'event_type'  => $request->event_type,
                'organizer'   => $request->organizer,
                'price'       => $request->price,
                'quota'       => $request->quota,
                'vip_price'   => $request->vip_price,
                'vip_quota'   => $request->vip_quota,
                'description' => $request->description,
                'status'      => $request->status,
            ]);
        }

        return redirect()->route('admin.event')->with(['success' => 'Data Event Berhasil Diubah']);
    }

    public function destroy($id): RedirectResponse
    {
        $event = Event::findOrFail($id);
        Storage::delete('eventposter/' . $event->poster);
        $event->delete();

        return redirect()->route('admin.event')->with(['success' => 'Data Event Berhasil Dihapus']);
    }
}