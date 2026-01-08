<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Events;
use App\Models\Orders;
use Illuminate\Http\Request;

class UserEventsController extends Controller
{
    public function index()
    {
        $events = Events::latest()->get();
        return view('user.dashboard', compact('events'));
    }

    public function show($id)
    {
        $event = Events::findOrFail($id);
        return view('user.events.show', compact('event'));
    }

    public function storeOrder(Request $request, $eventId)
    {
        $request->validate([
            'jumlah_tiket' => 'required|integer|min:1',
        ]);

        $event = Events::findOrFail($eventId);

        $order = new Orders();
        $order->user_id = auth()->user()->id;
        $order->event_id = $event->id;
        $order->jumlah_tiket = $request->jumlah_tiket;
        $order->total_harga = $event->harga_tiket * $request->jumlah_tiket;
        $order->status = 'pending';
        $order->payment_status = 'unpaid';
        $order->payment_method = 'transfer';
        $order->save();

        return redirect()->route('user.dashboard')->with('success', 'Pesanan Tiket Berhasil!');
    }
}

