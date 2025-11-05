<?php

namespace Database\Seeders;

use App\Models\kategories;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        kategories::create(
            [
                'code' => '001',
                'name' => 'kapsul',


            ]
        );
        kategories::create(
            [
                'code' => '002',
                'name' => 'tablet',

            ]
        );
    }
}
