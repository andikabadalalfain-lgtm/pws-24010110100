<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ProvinceSeeder::class,
            CitySeeder::class,
            DistrictSeeder::class,
        ]);
        $districts = [
            '11.71' => [
                ['code' => '11.71.01', 'name' => 'Meuraxa'],
                ['code' => '11.71.02', 'name' => 'Jaya Baru'],
                ['code' => '11.71.03', 'name' => 'Banda Raya'],
            ],
            '11.72' => [
                ['code' => '11.72.01', 'name' => 'Sukajaya'],
                ['code' => '11.72.02', 'name' => 'Sukakarya'],
            ],
            '11.73' => [
                ['code' => '11.73.01', 'name' => 'Langsa Timur'],
                ['code' => '11.73.02', 'name' => 'Langsa Lama'],
            ],
            '11.74' => [
                ['code' => '11.74.01', 'name' => 'Blang Mangat'],
                ['code' => '11.74.02', 'name' => 'Muara Dua'],
            ],
        ];

        foreach ($districts as $cityCode => $items) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($items as $item) {
                District::create(['city_id' => $city->id] + $item);
            }
        }
    }
}
