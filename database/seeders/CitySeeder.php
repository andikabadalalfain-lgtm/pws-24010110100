<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'ACEH')->firstOrFail();

        $cities = [
            ['code' => '11.71', 'name' => 'Kota Banda Aceh'],
            ['code' => '11.72', 'name' => 'Kota Sabang'],
            ['code' => '11.73', 'name' => 'Kota Langsa'],
            ['code' => '11.74', 'name' => 'Kota Lhokseumawe'],
        ];

        foreach ($cities as $city) {
            City::create(['province_id' => $province->id] + $city);
        }
    }
}
