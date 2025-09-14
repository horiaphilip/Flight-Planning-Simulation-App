@extends('layouts.template-admin')

@section('title', 'Add Flight')

@section('content')
    <h2>Add a New Flight</h2>

    <form action="{{ route('admin.store.flight') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="flight_number" class="form-label">Flight Number</label>
            <input type="text" class="form-control" id="flight_number" name="flight_number" required>
        </div>

        <div class="mb-3">
            <label for="departure_airport_id" class="form-label">Departure Airport</label>
            <select class="form-control" id="departure_airport_id" name="departure_airport_id" required>
                @foreach($airports as $airport)
                    <option value="{{ $airport->id }}">{{ $airport->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="arrival_airport_id" class="form-label">Arrival Airport</label>
            <select class="form-control" id="arrival_airport_id" name="arrival_airport_id" required>
                @foreach($airports as $airport)
                    <option value="{{ $airport->id }}">{{ $airport->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="departure_time" class="form-label">Departure Date & Time</label>
            <input type="datetime-local" class="form-control" id="departure_time" name="departure_time" required>
        </div>

        <div class="mb-3">
            <label for="arrival_time" class="form-label">Arrival Date & Time</label>
            <input type="datetime-local" class="form-control" id="arrival_time" name="arrival_time" required>
        </div>

        <div class="mb-3">
            <label for="seats_total" class="form-label">Total Seats</label>
            <input type="number" class="form-control" id="seats_total" name="seats_total" required>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" class="form-control" id="price" name="price" required>
        </div>

        <button type="submit" class="btn btn-primary">Add Flight</button>
    </form>
@endsection
