<?php

namespace Database\Seeders;

use App\Modules\Foundation\Models\City;
use App\Modules\Foundation\Models\Province;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        $provinces = json_decode(file_get_contents(database_path('data/provinces.json')), true);
        $cities = json_decode(file_get_contents(database_path('data/cities.json')), true);

        foreach ($provinces as $province) {
            Province::updateOrCreate(
                ['code' => $province['code']],
                ['name' => $province['name']]
            );
        }

        $provinceIds = Province::pluck('id', 'code');

        foreach ($cities as $city) {
            City::updateOrCreate(
                ['code' => $city['code']],
                [
                    'province_id' => $provinceIds[$city['province_code']],
                    'name' => $city['name'],
                ]
            );
        }
    }
}
