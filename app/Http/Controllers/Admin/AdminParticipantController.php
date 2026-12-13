<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;

class AdminParticipantController extends Controller
{
    public function index()
    {
        $participants = Registration::with(['user', 'event'])->latest()->get();
        return view('admin.participant', compact('participants'));
    }

    public function destroy(string $id): RedirectResponse
    {
        $registration = Registration::findOrFail($id);

        if ($registration->event) {
            if ($registration->ticket_type === 'VIP') {
                $registration->event->increment('vip_quota');
            } else {
                $registration->event->increment('quota');
            }
        }

        $registration->delete();

        return redirect()->route('admin.participant')->with(['success' => 'Data Peserta Berhasil Dihapus']);
    }
}
