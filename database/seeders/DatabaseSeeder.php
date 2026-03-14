<?php

namespace Database\Seeders;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\Organizer;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@events.com',
            'password' => bcrypt('password'),
        ]);

        $organizers = Organizer::factory(3)->create();

        $events = Event::factory(5)->create();

        $attendees = Attendee::factory(20)->create();

        foreach ($events as $event) {
            $tickets = Ticket::factory(rand(5, 15))->create([
                'event_id' => $event->id,
            ]);

            foreach ($tickets as $ticket) {
                Payment::factory()->create([
                    'ticket_id' => $ticket->id,
                    'amount' => $event->price,
                    'status' => 'completed',
                    'payment_date' => now(),
                ]);
            }
        }
    }
}