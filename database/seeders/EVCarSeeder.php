<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EVCarSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('evcar')->insert([
            [
                'evc_model'   => 'Model 3',
                'evc_year'    => 2017,
                'evc_price'   => 2000000,
                'evc_battery' => 75000,
                'evc_brd_id'  => 1,
            ],
            [
                'evc_model'   => 'Leaf',
                'evc_year'    => 2010,
                'evc_price'   => 1500000,
                'evc_battery' => 40000,
                'evc_brd_id'  => 2,
            ],
            [
                'evc_model'   => 'ZS EV',
                'evc_year'    => 2020,
                'evc_price'   => 1000000,
                'evc_battery' => 50300,
                'evc_brd_id'  => 3,
            ],
        ]);
    }
}
