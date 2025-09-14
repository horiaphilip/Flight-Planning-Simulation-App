@extends('layouts.template-admin')

@section('title', 'Flight List')

@section('content')
    <h2>Flight List</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Flight Number</th>
                <th>Departure Airport</th>
                <th>Arrival Airport</th>
                <th>Departure Date & Time</th>
                <th>Available Seats</th>
                <th>Number of Passengers</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($flights as $flight)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $flight->flight_number }}</td>
                    <td>{{ $flight->departureAirport->name }}</td>
                    <td>{{ $flight->arrivalAirport->name }}</td>
                    <td>{{ date('d-m-Y H:i', strtotime($flight->departure_time)) }}</td>
                    <td>{{ $flight->seats_total - $flight->passenger_count }}</td>
                    <td>{{ $flight->passenger_count }}</td>
                    <td>
                        <a href="{{ route('admin.edit.flight', $flight->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.delete.flight', $flight->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
