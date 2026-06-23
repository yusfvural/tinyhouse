<?php

namespace Database\Seeders;

use App\Models\TinyHouse;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TinyHouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $owners = User::where('role', 'owner')->get();

        if ($owners->isEmpty()) {
            $this->command->info('No users with "owner" role found. Skipping TinyHouseSeeder.');
            return;
        }

        foreach ($owners as $owner) {
            TinyHouse::factory()->count(rand(2, 5))->create([
                'owner_id' => $owner->id,
            ]);
        }
    }
}
