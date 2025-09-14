@extends('layouts.template-user')

@section('content')
<div class="container">
    <h1>My Cart</h1>

    @if($flights->isEmpty())
        <p>You have no flights in your cart.</p>
    @else
        <ul class="list-group mb-4">
            @foreach($flights as $flight)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    {{ $flight->departureAirport->name }} → {{ $flight->arrivalAirport->name }} | {{ $flight->price }} €
                    <a href="{{ route('user.cart.remove', $flight->id) }}" class="btn btn-sm btn-danger">Remove</a>
                </li>
            @endforeach
        </ul>

        <p><strong>Total:</strong> {{ $total }} €</p>

        <form method="POST" action="{{ route('user.cart.checkout') }}">
            @csrf
            <h4>Passengers:</h4>
            <div id="passenger-list">
                <div class="passenger mb-2">
                    <input type="text" name="passengers[0][first_name]" placeholder="First Name" required class="form-control mb-1">
                    <input type="text" name="passengers[0][last_name]" placeholder="Last Name" required class="form-control mb-1">
                </div>
            </div>
            <button type="button" onclick="addPassenger()" class="btn btn-sm btn-secondary mb-3">Add Passenger</button>

            <button type="submit" class="btn btn-primary">Complete Reservation</button>
        </form>
    @endif
</div>

<script>
let index = 1;
function addPassenger() {
    const container = document.getElementById('passenger-list');
    container.insertAdjacentHTML('beforeend', `
        <div class="passenger mb-2">
            <input type="text" name="passengers[${index}][first_name]" placeholder="First Name" required class="form-control mb-1">
            <input type="text" name="passengers[${index}][last_name]" placeholder="Last Name" required class="form-control mb-1">
        </div>
    `);
    index++;
}
</script>
@endsection
