<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {

    /**
     * Run the database seeds.
     */
    const DESCPROD = '<p>Sed lacus. Donec lectus. Nullam pretium nibh ut turpis. Nam bibendum. In nulla tortor, elementum vel, tempor at, varius non, purus. Mauris vitae nisl nec metus placerat consectetuer. Donec ipsum. Proin imperdiet est. Phasellus dapibus semper urna. Pellentesque ornare, orci in consectetuer hendrerit, urna elit eleifend nunc, ut consectetuer nisl felis ac diam. Etiam non felis. Donec ut ante. In id eros. Suspendisse lacus turpis, cursus egestas at sem. Phasellus pellentesque. Mauris quam enim, molestie in, rhoncus ut, lobortis a, est. </p><p>Sed lacus. Donec lectus. Nullam pretium nibh ut turpis. Nam bibendum. In nulla tortor, elementum vel, tempor at, varius non, purus. Mauris vitae nisl nec metus placerat consectetuer. Donec ipsum. Proin imperdiet est. Phasellus dapibus semper urna. Pellentesque ornare, orci in consectetuer hendrerit, urna elit eleifend nunc, ut consectetuer nisl felis ac diam. Etiam non felis. Donec ut ante. In id eros. Suspendisse lacus turpis, cursus egestas at sem. Phasellus pellentesque. Mauris quam enim, molestie in, rhoncus ut, lobortis a, est.</p>';

    public function run(): void {

        DB::table('users')->insert([
            ['name' => 'Admin', 'surname' => 'Sistema', 'email' => 'admin@eventitalia.it', 'username' => 'admin',
                'password' => Hash::make('adminadmin'), 'role' => '4', 'dob' => '1980-01-01', 'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s")],
            ['name' => 'Mario', 'surname' => 'Organizzatore', 'email' => 'mario@org.it', 'username' => 'mario_org',
                'password' => Hash::make('mariomario'), 'role' => '3', 'dob' => '1985-05-15', 'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s")],
            ['name' => 'Alex', 'surname' => 'Cliente', 'email' => 'alex@user.it', 'username' => 'alexalex',
                'password' => Hash::make('alexalex'), 'role' => '2', 'dob' => '1995-10-20', 'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s")],
        ]);

        DB::table('events')->insert([
            [
                'title' => 'Concerto Roma', 
                'event_date' => '2026-07-15 21:00:00',
                'location' => 'Stadio Olimpico, Roma',
                'city' => 'Roma',
                'description' => 'Un grande concerto sotto le stelle nella capitale.',
                'price' => 50.00, 
                'total_tickets' => 1000, 
                'available_tickets' => 950, 
                'image' => 'concert.jpg',
                'organizer_id' => 2
            ],
            [
                'title' => 'Mostra d\'Arte Ancona', 
                'event_date' => '2026-06-10 10:00:00',
                'location' => 'Mole Vanvitelliana, Ancona',
                'city' => 'Ancona',
                'description' => 'Esposizione di opere d\'arte moderna e contemporanea.',
                'price' => 15.00, 
                'total_tickets' => 200, 
                'available_tickets' => 180, 
                'image' => 'art.jpg',
                'organizer_id' => 2
            ],
        ]);
    }
}
