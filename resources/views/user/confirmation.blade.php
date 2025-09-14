<h2>Booking Confirmed</h2>

<p>Flight: {{ $reservation->flight->flight_number }}</p>
<p>From: {{ $reservation->flight->departureAirport->name }}</p>
<p>To: {{ $reservation->flight->arrivalAirport->name }}</p>

<h3>Passengers:</h3>
<ul>
    @foreach($reservation->passengers as $p)
        <li>{{ $p->first_name }} {{ $p->last_name }} ({{ $p->email }})</li>
    @endforeach
</ul>
