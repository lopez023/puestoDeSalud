<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class productoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('productos')->insert(['id'=>'1','nombre'=>'mesa','descripcion'=>'para  la sala',
            'precio'=>5,'stock'=>8]);
    }
}
