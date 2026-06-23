<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\TinyHouse;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tinyHouses = TinyHouse::all();
        $tenants = User::where('role', 'tenant')->get();

        if ($tinyHouses->isEmpty() || $tenants->isEmpty()) {
            $this->command->info('No tiny houses or tenants found. Skipping ReservationSeeder.');
            return;
        }

        foreach ($tinyHouses as $tinyHouse) {
            $reservationCount = rand(5, 15);

            for ($i = 0; $i < $reservationCount; $i++) {
                $reservation = Reservation::factory()->make();
                $checkIn = new Carbon($reservation->check_in);
                $checkOut = new Carbon($reservation->check_out);
                $nights = $checkIn->diffInDays($checkOut);
                $totalPrice = $tinyHouse->price_per_night * $nights;

                Reservation::create([
                    'tiny_house_id' => $tinyHouse->id,
                    'user_id' => $tenants->random()->id,
                    'check_in' => $reservation->check_in,
                    'check_out' => $reservation->check_out,
                    'total_price' => $totalPrice,
                    'status' => $reservation->status,
                    'payment_status' => $reservation->payment_status,
                ]);
            }
        }
    }
}
