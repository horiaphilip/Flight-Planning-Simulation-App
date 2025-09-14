@extends('layouts.template-user')

@section('content')
<div class="container">
    <h1>Available Flights</h1>

    <form method="GET" action="{{ route('user.flights.search') }}" class="mb-4">
        <div class="row">
            <div class="col">
                <select name="departure_airport_id" class="form-control">
                    <option value="">Departure Airport</option>
                    @foreach($airports as $airport)
                        <option value="{{ $airport->id }}" {{ request('departure_airport_id') == $airport->id ? 'selected' : '' }}>
                            {{ $airport->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col">
                <select name="arrival_airport_id" class="form-control">
                    <option value="">Arrival Airport</option>
                    @foreach($airports as $airport)
                        <option value="{{ $airport->id }}" {{ request('arrival_airport_id') == $airport->id ? 'selected' : '' }}>
                            {{ $airport->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col">
                <input type="date" name="departure_date" class="form-control" value="{{ request('departure_date') }}">
            </div>
            <div class="col">
                <input type="date" name="arrival_date" class="form-control" value="{{ request('arrival_date') }}">
            </div>
            <div class="col">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </div>
    </form>

    <div class="row">
        @forelse($flights as $flight)
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-body">
                        <h5 class="card-title">{{ $flight->departureAirport->name }} → {{ $flight->arrivalAirport->name }}</h5>
                        <p class="card-text">
                            Departure: {{ $flight->departure_time }} <br>
                            Arrival: {{ $flight->arrival_time }} <br>
                            Price: {{ $flight->price }} €
                        </p>
                        <form method="POST" action="{{ route('user.cart.add') }}">
                            @csrf
                            <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                            <button type="submit" class="btn btn-success">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p>No flights found.</p>
        @endforelse
    </div>
    <a href="{{ route('user.cart.view') }}" class="btn btn-primary mb-3">
    🛒 Checkout
</a>
</div>
@endsection
