@extends('layouts.template-user')

@section('content')
<div class="container">
    <h1>Reservation Completed</h1>

    @foreach($reservations as $reservation)
        <div class="card mb-3">
            <div class="card-body">
                <h5>Flight: {{ $reservation->flight->departureAirport->name }} → {{ $reservation->flight->arrivalAirport->name }}</h5>
                <p>
                    Departure: {{ $reservation->flight->departure_time }}<br>
                    Arrival: {{ $reservation->flight->arrival_time }}<br>
                    Passengers:
                    <ul>
                        @foreach($reservation->passengers as $passenger)
                            <li>{{ $passenger->first_name }} {{ $passenger->last_name }} ({{ $passenger->email }})</li>
                        @endforeach
                    </ul>
                </p>
            </div>
        </div>
    @endforeach

    <a href="{{ route('user.flights.search') }}" class="btn btn-primary">Back to Flights</a>
</div>
@endsection
