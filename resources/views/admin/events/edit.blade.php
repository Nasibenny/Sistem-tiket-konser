@extends('layouts.app-admin')

@section('content')
    <h1>Edit Event</h1>

    <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="nama_event">Nama Event</label>
        <input type="text" name="nama_event" value="{{ $event->nama_event }}" required><br>

        <label for="tanggal_event">Tanggal Event</label>
        <input type="datetime-local" name="tanggal_event" value="{{ $event->tanggal_event }}" required><br>

        <label for="lokasi_event">Lokasi Event</label>
        <input type="text" name="lokasi_event" value="{{ $event->lokasi_event }}" required><br>

        <label for="harga_tiket">Harga Tiket</label>
        <input type="number" name="harga_tiket" value="{{ $event->harga_tiket }}" required><br>

        <label for="image">Pamflet Event (Opsional)</label>
        <input type="file" name="image"><br>

        <label for="location">Lokasi untuk Google Maps (Opsional)</label>
        <input type="text" name="location" value="{{ $event->location }}"><br>

        <button type="submit">Update</button>
    </form>
@endsection
