@extends('layouts.app-user')

@section('content')
    <div class="container">
        <h1 class="text-center">Daftar Pesanan Tiket</h1>

        @if ($orders->isEmpty())
            <p class="text-center">Anda belum melakukan pesanan tiket.</p>
        @else
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Event</th>
                            <th>Jumlah Tiket</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Metode Pembayaran</th>
                            <th>Tanggal Pesan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $index => $order)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $order->event->nama_event }}</td>
                                <td>{{ $order->jumlah_tiket }}</td>
                                <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                <td>{{ ucfirst($order->status) }}</td>
                                <td>{{ ucfirst($order->payment_method) }}</td>
                                <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
