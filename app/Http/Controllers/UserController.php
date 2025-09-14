<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Flight;
use App\Models\Airport;
use App\Models\Reservation;
use App\Models\Passenger;

class UserController extends Controller
{
    public function account()
    {
        return view('user.account');
    }

    public function searchFlights(Request $request)
    {
        $query = Flight::query();
        $airports = Airport::all();

        if ($request->filled('departure_airport_id')) {
            $query->where('departure_airport_id', $request->departure_airport_id);
        }

        if ($request->filled('arrival_airport_id')) {
            $query->where('arrival_airport_id', $request->arrival_airport_id);
        }

        if ($request->filled('departure_date')) {
            $query->whereDate('departure_time', $request->departure_date);
        }

        if ($request->filled('arrival_date')) {
            $query->whereDate('arrival_time', $request->arrival_date);
        }

        $flights = $query->with(['departureAirport', 'arrivalAirport'])->get();

        return view('user.flights', [
            'flights' => $flights,
            'airports' => $airports
        ]);
    }

    public function addToCart(Request $request)
    {
        $flightId = $request->input('flight_id');
        $cart = session()->get('cart', []);

        if (!in_array($flightId, $cart)) {
            $cart[] = $flightId;
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Flight added to cart.');
    }

    public function viewCart()
    {
        $flightIds = session()->get('cart', []);
        $flights = Flight::whereIn('id', $flightIds)
            ->with(['departureAirport', 'arrivalAirport'])
            ->get();

        $total = $flights->sum('price');

        return view('user.cart', [
            'flights' => $flights,
            'total' => $total
        ]);
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);
        if (($key = array_search($id, $cart)) !== false) {
            unset($cart[$key]);
        }
        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Flight removed from cart.');
    }

    public function checkoutCart(Request $request)
    {
        $request->validate([
            'passengers.*.first_name' => 'required|string',
            'passengers.*.last_name' => 'required|string',
        ]);

        $cart = session()->get('cart', []);
        $reservations = [];
        $userEmail = auth()->user()->email;

        foreach ($cart as $flightId) {
            $reservation = Reservation::create([
                'user_id' => auth()->id(),
                'flight_id' => $flightId
            ]);

            foreach ($request->passengers as $passenger) {
                Passenger::create([
                    'reservation_id' => $reservation->id,
                    'first_name' => $passenger['first_name'],
                    'last_name' => $passenger['last_name'],
                    'email' => $userEmail
                ]);
            }

            $reservations[] = $reservation;
        }

        session()->forget('cart');

        return view('user.checkout-confirmation', [
            'reservations' => $reservations
        ]);
    }

    public function showBooking($id)
    {
        $reservation = Reservation::with([
            'flight',
            'passengers',
            'flight.departureAirport',
            'flight.arrivalAirport'
        ])->findOrFail($id);

        return view('user.confirmation', [
            'reservation' => $reservation
        ]);
    }

    public function bookFlight(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'passengers.*.first_name' => 'required|string',
            'passengers.*.last_name' => 'required|string',
            'email' => 'required|email'
        ]);

        $reservation = Reservation::create([
            'user_id' => auth()->id(),
            'flight_id' => $request->flight_id
        ]);

        foreach ($request->passengers as $passenger) {
            Passenger::create([
                'reservation_id' => $reservation->id,
                'first_name' => $passenger['first_name'],
                'last_name' => $passenger['last_name'],
                'email' => $request->email
            ]);
        }

        return redirect()->route('user.bookings.show', $reservation->id);
    }
}
