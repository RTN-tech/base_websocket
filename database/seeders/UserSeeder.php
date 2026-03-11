<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 30; $i++) {
            $mdp = "litchi".rand(100, 999);
            User::factory()->controlleur()->create([
                'nom' => 'MonLitchi ' . $i,
                'email' => 'u'.$i.'@monlitchi.mg',
                "password" => Hash::make($mdp),
            ]);

            logger()->info('u'.$i.'@monlitchi.mg'. ' '.$mdp);
        }
    }
}
