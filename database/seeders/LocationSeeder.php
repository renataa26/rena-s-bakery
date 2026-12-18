<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            [
                'name' => 'Rena’s Bakery - Cabang Utama',
                'address' => 'Jl. Bunga Sakura No. 12, Kebayoran, Jakarta Selatan',
                'phone' => '021-555-0123',
                'open_time' => '08:00',
                'close_time' => '21:00',
                'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Jakarta+Selatan',
                'is_main' => true,
            ],
            [
                'name' => 'Rena’s Bakery - Cabang Bandung',
                'address' => 'Jl. Riau No. 88, Citarum, Bandung',
                'phone' => '022-444-8899',
                'open_time' => '09:00',
                'close_time' => '20:00',
                'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Bandung',
                'is_main' => false,
            ],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(['maps_url' => $location['maps_url']], $location);
        }
    }
}
