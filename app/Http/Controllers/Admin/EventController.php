<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Events;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Events::latest()->get();
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

   
     public function store(Request $request)
    {
        // Validasi request
        $request->validate([
            'nama_event' => 'required',
            'tanggal_event' => 'required|date',
            'lokasi_event' => 'required',
            'harga_tiket' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',  // Validasi gambar
            'location' => 'nullable|string|max:255',
        ]);

        // Menyimpan data event
        $event = new Events();
        $event->nama_event = $request->nama_event;
        $event->tanggal_event = $request->tanggal_event;
        $event->lokasi_event = $request->lokasi_event;
        $event->harga_tiket = $request->harga_tiket;

        // Menyimpan gambar
        if ($request->hasFile('image')) {
            $event->image = $request->file('image')->store('event_images', 'public');  // Menyimpan gambar
        }

        $event->location = $request->location;
        $event->save();  // Simpan data ke database

        return redirect()->route('admin.events.index');  // Redirect ke halaman daftar event
    }

    public function edit(Events $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Events $event)
    {
       
        $request->validate([
        'nama_event' => 'required|string|max:255',
        'tanggal_event' => 'required|date',
        'lokasi_event' => 'required|string|max:255',
        'harga_tiket' => 'required|numeric',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'location' => 'nullable|string|max:255',
    ]);

    // Update data event
    $event->nama_event = $request->nama_event;  // Perbaikan: Gunakan nilai dari request
    $event->tanggal_event = $request->tanggal_event;  // Perbaikan: Gunakan nilai dari request
    $event->lokasi_event = $request->lokasi_event;  // Perbaikan: Gunakan nilai dari request
    $event->harga_tiket = $request->harga_tiket;  // Perbaikan: Gunakan nilai dari request

    // Menyimpan gambar baru jika ada
    if ($request->hasFile('image')) {
        if ($event->image) {
            // Hapus gambar lama jika ada
            Storage::delete('public/' . $event->image);
        }
        $event->image = $request->file('image')->store('event_images', 'public');
    }

    $event->location = $request->location;  // Perbaikan: Gunakan nilai dari request
     // Menyimpan user_id untuk menghubungkan dengan pengguna yang membuat event
    $event->user_id = auth()->user()->id;  // Menggunakan ID pengguna yang sedang login
    
    $event->save(); // Menyimpan perubahan ke database

    return redirect()->route('admin.events.index'); // Redirect ke daftar event
    }

    public function destroy(Events $event)
    {
        if ($event->image) {
            Storage::delete('public/' . $event->image);
        }
        $event->delete();
        return back()->with('success', 'Event berhasil dihapus');
    }
}
