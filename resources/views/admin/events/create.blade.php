@extends('layouts.app-admin')

@section('content')
    <h1>Tambah Event</h1>

    <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label for="nama_event">Nama Event</label>
        <input type="text" name="nama_event" id="nama_event" required><br>

        <label for="tanggal_event">Tanggal Event</label>
        <input type="datetime-local" name="tanggal_event" id="tanggal_event" required><br>

        <label for="lokasi_event">Lokasi Event</label>
        <input type="text" name="lokasi_event" id="lokasi_event" required><br>

        <label for="harga_tiket">Harga Tiket</label>
        <input type="number" name="harga_tiket" id="harga_tiket" required><br>

        <!-- Upload Gambar -->
        <label for="image">Pamflet Event</label>
        <input type="file" name="image" id="image" accept="image/*" required><br>

        <label for="location">Lokasi untuk Google Maps (Opsional)</label>
        <input type="text" name="location" id="location"><br>

        <button type="submit">Simpan</button>
    </form>
@endsection
