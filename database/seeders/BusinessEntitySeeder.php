<?php

namespace Database\Seeders;

use App\Modules\Foundation\Models\BusinessEntity;
use Illuminate\Database\Seeder;

class BusinessEntitySeeder extends Seeder
{
    public function run(): void
    {
        $entities = [
            'PT' => 'Perseroan Terbatas',
            'CV' => 'Commanditaire Vennootschap',
            'UD' => 'Usaha Dagang',
            'FA' => 'Firma',
            'KOP' => 'Koperasi',
            'YYS' => 'Yayasan',
            'PRB' => 'Perorangan',
        ];

        foreach ($entities as $code => $name) {
            BusinessEntity::updateOrCreate(['code' => $code], ['name' => $name]);
        }
    }
}
