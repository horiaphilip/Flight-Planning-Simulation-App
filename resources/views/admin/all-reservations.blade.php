@extends('layouts.template-admin')

@section('title', 'All Reservations')

@section('content')
    <h2>All reservations</h2>

    @if($reservations->isEmpty())
        <p>No reservations.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Reservation ID</th>
                    <th>Flight</th>
                    <th>Passenger Name</th>
                    <th>Email</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reservations as $reservation)
                    @foreach ($reservation->passengers as $passenger)
                        <tr>
                            <td>{{ $reservation->id }}</td>
                            <td>{{ $reservation->flight->flight_number }}</td>
                            <td>{{ $passenger->first_name }} {{ $passenger->last_name }}</td>
                            <td>{{ $passenger->email }}</td>
                            <td>{{ $reservation->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
