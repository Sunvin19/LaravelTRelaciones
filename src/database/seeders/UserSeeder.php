<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    
    public function run(): void{
        /* Esto es para crear en la base de datos más usuarios
     Run the database seeds.
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
        ]);
        User::create([
            'name' => 'Backup',
            'email' => 'backup@example.com',
            'password' => Hash::make('password'),
        ]);
        User::create([
            'name' => 'NoPhone',
            'email' => 'nophone@example.com',
            'password' => Hash::make('password'),
        ]);
        */

    User::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
    ]);

    User::create([
        'name' => 'NoPhone',
        'email' => 'nophone@example.com',
        'password' => Hash::make('password'),
    ]);
            
    } 
}
