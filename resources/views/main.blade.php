@extends('layouts.navigation')

@section('title', 'Home')

@section('content')
<h1>Daftar Event</h1>

@foreach($events as $event)
    <div>
        <h3>{{ $event->event_name }}</h3>
        <p>{{ $event->event_date }}</p>
        <p>{{ $event->event_location }}</p>
        <p>Harga: Rp {{ number_format($event->ticket_price) }}</p>

        <a href="/event/{{ $event->id }}">Beli Tiket</a>
    </div>
    <hr>
@endforeach
@endsection
