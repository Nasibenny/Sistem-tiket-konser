@extends('layouts.app-user')

@section('content')
    <div class="container">
        <h1 class="text-center">{{ $event->nama_event }}</h1>
        <div class="row">
            <div class="col-md-6">
                <img src="{{ asset('storage/' . $event->image) }}" class="img-fluid" alt="Event Image">
            </div>
            <div class="col-md-6">
                <h4>Detail Event</h4>
                <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($event->tanggal_event)->format('d M Y') }}</p>
                <p><strong>Lokasi:</strong> {{ $event->lokasi_event }}</p>
                <p><strong>Harga Tiket:</strong> Rp {{ number_format($event->harga_tiket, 0, ',', '.') }}</p>
                <p><strong>Lokasi:</strong> {{ $event->location }}</p>

                <h4>Pembelian Tiket</h4>
                <form action="{{ route('user.orders.store', $event->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="jumlah_tiket" class="form-label">Jumlah Tiket</label>
                        <input type="number" class="form-control" id="jumlah_tiket" name="jumlah_tiket" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-success">Beli Tiket</button>
                </form>
            </div>
        </div>
    </div>
@endsection
