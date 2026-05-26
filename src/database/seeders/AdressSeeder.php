<?php

namespace Database\Seeders;

use App\Models\Adress;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Adress::create([
            'adress' => 'Calle 1',
            'postal_code' => 46004,
            'poblation' => 446,
            'user_id' => User::where('name', 'Admin')->first()->id,
        ]);
        Adress::create([
            'adress' => 'Calle 10',
            'postal_code' => 46054,
            'poblation' => 644,
            'user_id' => User::where('name', 'Admin')->first()->id,
        ]);

        Adress::create([
            'adress' => 'Calle 2',
            'postal_code' => 46003,
            'poblation' => 436,
            'user_id' => User::where('name', 'NoPhone')->first()->id,
        ]);
        /* Haría falta otro usuario en la tabla de 1 a Muchos
        Adress::create([
            'adress' => 'Calle 3',
            'postal_code' => 46002,
            'poblation' => 426,
            'user_id' => User::where('name', 'Backup')->first()->id,
        ]);
        */
    }
}
