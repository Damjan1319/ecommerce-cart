<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder za kreiranje admin korisnika
 * 
 * Kreira dummy admin korisnika koji će primati email obaveštenja
 * o niskom stanju zaliha i dnevne izveštaje o prodaji.
 */
class AdminUserSeeder extends Seeder
{
    /**
     * Pokreće seeder.
     */
    public function run(): void
    {
        // Provera da li admin već postoji
        $admin = User::where('email', 'admin@example.com')->first();

        if (!$admin) {
            // Kreiranje admin korisnika
            User::create([
                'name' => 'Admin Korisnik',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'), // Default password za testiranje
            ]);

            $this->command->info('Admin korisnik je uspešno kreiran.');
            $this->command->info('Email: admin@example.com');
            $this->command->info('Password: password');
        } else {
            $this->command->info('Admin korisnik već postoji.');
        }
    }
}
