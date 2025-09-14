<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Airport;

class AirportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    
     public function run(): void
     {
         $airports = [
             ['name' => 'Henri Coanda International Airport', 'code' => 'OTP', 'city' => 'Bucharest', 'country' => 'Romania'],
             ['name' => 'Charles de Gaulle Airport', 'code' => 'CDG', 'city' => 'Paris', 'country' => 'France'],
             ['name' => 'Heathrow Airport', 'code' => 'LHR', 'city' => 'London', 'country' => 'United Kingdom'],
             ['name' => 'John F. Kennedy International Airport', 'code' => 'JFK', 'city' => 'New York', 'country' => 'USA'],
         ];
 
         foreach ($airports as $airport) {
             Airport::create($airport);
         }
     }
}
