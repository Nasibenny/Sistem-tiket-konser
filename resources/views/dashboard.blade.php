@extends('layouts.app-user')

@section('content')
    {{-- <div class="container">
        <h1 class="text-center">Daftar Event</h1>
        <div class="row">
            @foreach ($events as $event)
                <div class="col-md-4">
                    <div class="card mb-4">
                        <img src="{{ asset('storage/' . $event->image) }}" class="card-img-top" alt="Event Image">
                        <div class="card-body">
                            <h5 class="card-title">{{ $event->nama_event }}</h5>
                            <p class="card-text">Tanggal: {{ \Carbon\Carbon::parse($event->tanggal_event)->format('d M Y') }}</p>
                            <p class="card-text">Lokasi: {{ $event->lokasi_event }}</p>
                            <p class="card-text">Harga Tiket: Rp {{ number_format($event->harga_tiket, 0, ',', '.') }}</p>
                            <a href="{{ route('user.events.show', $event->id) }}" class="btn btn-primary">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div> --}}
@endsection
