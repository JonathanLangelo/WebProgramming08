<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class temans extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('temans')->insert([
            'nama' => 'Johnny',
            'alamat' => 'Jl. Tukad Pakerisan',
            'kota' => 'Denpasar',
            'telp' => '08123456789'
        ]);
    }
}
