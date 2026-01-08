@extends('layouts.app')

@section('content')
<h2>{{ $event->event_name }}</h2>

<p>{{ $event->event_date }}</p>
<p>{{ $event->event_location }}</p>
<p>Harga: Rp {{ number_format($event->ticket_price) }}</p>

<form method="POST" action="/order">
    @csrf
    <input type="hidden" name="event_id" value="{{ $event->id }}">

    <label>Jumlah Tiket</label>
    <input type="number" name="jumlah_tiket" min="1">

    <button type="submit">Pesan Tiket</button>
</form>
@endsection
