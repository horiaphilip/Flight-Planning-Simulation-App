@extends('layouts.template-admin')

@section('title', 'Admin Dashboard')

@section('content')
    <h2>Welcome to the Admin Dashboard!</h2>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="btn-group" role="group" aria-label="Actions">
                <a href="{{ route('admin.create.flight') }}" class="btn btn-primary">Add New Flight</a>
                <a href="{{ route('admin.list.flights') }}" class="btn btn-warning">Manage Flights</a>
                <a href="{{ route('admin.all.reservations') }}" class="btn btn-primary">Show Reservations</a>
                </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Total Flights</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $totalFlights }}</h5>
                    <p class="card-text">Total number of flights in the system.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Total Reservations</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $totalReservations }}</h5>
                    <p class="card-text">Total number of reservations made by clients.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header">Total Passengers</div>
                <div class="card-body">
                    <h5 class="card-title">{{ $totalPassengers }}</h5>
                    <p class="card-text">Total number of passengers across all flights.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
