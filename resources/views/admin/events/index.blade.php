@extends('layouts.app-admin')

@section('content')

<a href="{{ route('admin.events.create') }}">Tambah Event</a>

@foreach($events as $event)
    <div>
        <!-- Nama Event -->
        <b>{{ $event->nama_event }}</b><br>

        <!-- Harga Tiket -->
        <p>Rp {{ number_format($event->harga_tiket) }}</p>

        <!-- Foto Pamflet -->
        @if($event->image)
            <br>
            <img src="{{ asset('storage/' . $event->image) }}" alt="Pamflet Event" style="max-width: 200px;">
        @endif

        <!-- Tombol Edit -->
        <a href="{{ route('admin.events.edit', $event) }}">Edit</a>

        <!-- Form Hapus -->
        <form method="POST" action="{{ route('admin.events.destroy', $event) }}">
            @csrf @method('DELETE')
            <button>Hapus</button>
        </form>
    </div>
    <hr>
@endforeach
@endsection
