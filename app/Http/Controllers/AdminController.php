<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Flight;
use App\Models\Airport;
use App\Models\Passenger;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalFlights = Flight::count();
        $totalReservations = Reservation::count();
        $totalPassengers = Passenger::count();

        return view('admin.dashboard', [
            'totalFlights' => $totalFlights,
            'totalReservations' => $totalReservations,
            'totalPassengers' => $totalPassengers
        ]);
    }

    public function createFlight()
    {
        $airports = Airport::all();  
        return view('admin.create-flight', ['airports' => $airports]);
    }

    public function storeFlight(Request $request)
    {
        $request->validate([
            'flight_number' => 'required|unique:flights,flight_number',
            'departure_airport_id' => 'required|exists:airports,id',
            'arrival_airport_id' => 'required|exists:airports,id',
            'departure_time' => 'required|date|after:now',
            'arrival_time' => 'required|date|after:departure_time',
            'seats_total' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        Flight::create([
            'flight_number' => $request->flight_number,
            'departure_airport_id' => $request->departure_airport_id,
            'arrival_airport_id' => $request->arrival_airport_id,
            'departure_time' => date('Y-m-d H:i:s', strtotime($request->departure_time)),
            'arrival_time' => date('Y-m-d H:i:s', strtotime($request->arrival_time)),
            'seats_total' => $request->seats_total,
            'price' => $request->price,
        ]);

        return redirect()->route('admin.list.flights')->with('success', 'Flight created successfully!');
    }

    public function editFlight($id)
    {
        $flight = Flight::findOrFail($id);
        $airports = Airport::all();
        return view('admin.edit-flight', ['flight' => $flight, 'airports' => $airports]);
    }

    public function updateFlight(Request $request, $id)
    {
        $request->validate([
            'flight_number' => 'required',
            'departure_airport_id' => 'required|exists:airports,id',
            'arrival_airport_id' => 'required|exists:airports,id',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'seats_total' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        $flight = Flight::findOrFail($id);
        $flight->update([
            'flight_number' => $request->flight_number,
            'departure_airport_id' => $request->departure_airport_id,
            'arrival_airport_id' => $request->arrival_airport_id,
            'departure_time' => date('Y-m-d H:i:s', strtotime($request->departure_time)),
            'arrival_time' => date('Y-m-d H:i:s', strtotime($request->arrival_time)),
            'seats_total' => $request->seats_total,
            'price' => $request->price,
        ]);

        return redirect()->route('admin.list.flights')->with('success', 'Flight updated successfully!');
    }

    public function deleteFlight($id)
    {
        $flight = Flight::findOrFail($id);
        $flight->delete();

        return redirect()->route('admin.list.flights')->with('success', 'Flight deleted successfully!');
    }

    public function listFlights()
    {
        $flights = Flight::all();

        foreach ($flights as $flight) {
            $flight->passenger_count = $flight->reservations->sum(function ($reservation) {
                return $reservation->passengers->count();
            });
        }

        return view('admin.list-flights', ['flights' => $flights]);
    }

    public function allReservations()
    {
        $reservations = Reservation::with(['flight', 'passengers'])->latest()->get();
        return view('admin.all-reservations', ['reservations' => $reservations]);
    }
}
