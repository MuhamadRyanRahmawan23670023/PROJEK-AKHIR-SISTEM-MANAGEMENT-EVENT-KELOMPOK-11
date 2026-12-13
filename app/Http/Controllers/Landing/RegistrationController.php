<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function store(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'phone'       => 'required|min:9',
            'ticket_type' => 'required|in:Reguler,VIP',
        ], [
            'phone.required' => 'Nomor WhatsApp / HP wajib diisi.',
            'phone.min'      => 'Nomor WhatsApp / HP minimal 9 digit.',
        ]);

        $event = Event::findOrFail($id);

        if ($request->ticket_type === 'VIP') {
            if ($event->vip_price === null || $event->vip_quota <= 0) {
                return back()->with('error', 'Maaf, kuota tiket VIP sudah habis atau tidak tersedia.');
            }
            $amount = $event->vip_price;
            $event->decrement('vip_quota');
        } else {
            if ($event->quota <= 0) {
                return back()->with('error', 'Maaf, kuota tiket Reguler sudah habis.');
            }
            $amount = $event->price;
            $event->decrement('quota');
        }

        $ticketCode = 'EVT-' . strtoupper(Str::random(6));
        $status     = $amount == 0 ? 'paid' : 'pending';
        $snapToken  = null;

        if ($amount > 0) {
            \Midtrans\Config::$serverKey    = env('MIDTRANS_SERVER_KEY');
            \Midtrans\Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
            \Midtrans\Config::$isSanitized  = true;
            \Midtrans\Config::$is3ds        = true;

            $params = [
                'transaction_details' => [
                    'order_id'     => $ticketCode,
                    'gross_amount' => (int) $amount,
                ],
                'customer_details' => [
                    'first_name' => Auth::user()->name,
                    'email'      => Auth::user()->email,
                    'phone'      => $request->phone,
                ],
                'callbacks' => [
                    'finish' => route('my.tickets'),
                ],
            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);
        }

        Registration::create([
            'user_id'     => Auth::id(),
            'event_id'    => $event->id,
            'ticket_code' => $ticketCode,
            'phone'       => $request->phone,
            'ticket_type' => $request->ticket_type,
            'amount'      => $amount,
            'status'      => $status,
            'snap_token'  => $snapToken,
        ]);

        return redirect()->route('my.tickets')->with('success', 'Pendaftaran tiket berhasil! Silakan cek tiket Anda di bawah ini.');
    }

    public function myTickets()
    {
        $registrations = Registration::with('event')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        \Midtrans\Config::$serverKey    = env('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);

        foreach ($registrations as $item) {
            if ($item->status === 'pending' && $item->snap_token) {
                try {
                    $status = \Midtrans\Transaction::status($item->ticket_code);
                    if (in_array($status->transaction_status, ['settlement', 'capture'])) {
                        $item->update(['status' => 'paid']);
                    }
                } catch (\Exception $e) {
                }
            }
        }

        return view('landing.mytickets', compact('registrations'));
    }

    public function paySuccess(string $id)
    {
        $registration = Registration::where('user_id', Auth::id())->findOrFail($id);
        $registration->update(['status' => 'paid']);

        return response()->json(['status' => 'success']);
    }
}
