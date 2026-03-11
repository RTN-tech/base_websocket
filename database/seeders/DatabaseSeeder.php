<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $data = [ 
            ['nom' => 'mbola', 'email' => 'mbola@dna.mg'],
            ['nom' => 'nel', 'email' => 'nel@dna.mg'],
            ['nom' => 'kadafi', 'email'=> 'kadafi@dna.mg'],
            ['nom' => 'FLASMON Jame', 'email'=> 'flasmonjame53@gmail.com'],
            ['nom' => 'DNA WEBHOSTING','email' => 'contact@dna.mg']
        ];

        foreach ($data as $item) {
            $user = User::factory()->create([
                'nom' => $item['nom'],
                'email' => $item['email'],
                'role' => RoleName::SUPER_ADMIN->value,
            ]);
            $user->assignRole(RoleName::SUPER_ADMIN->value);    
        }
    }
}


