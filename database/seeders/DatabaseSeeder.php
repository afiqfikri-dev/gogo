<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['Admin User', 'admin@gogo.test', 'admin', '0123456001'],
            ['Manager User', 'manager@gogo.test', 'manager', '0123456002'],
            ['Afiq User', 'user@gogo.test', 'user', '0123456003'],
        ];

        foreach ($users as [$name, $email, $role, $phone]) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'phone_number' => $phone,
                    'role' => $role,
                    'password' => Hash::make('password'),
                ]
            );
        }

        $activities = [
            [
                'name' => 'Broga Sunrise Hiking',
                'category' => 'Hiking',
                'description' => 'A guided sunrise hike with safety briefing, scenic ridge views, and beginner-friendly pacing.',
                'location' => 'Broga Hill, Selangor',
                'price' => 85,
                'image_url' => 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=1200&q=80',
                'guide' => 'Encik Farid',
                'meeting' => 'Broga Hill entrance',
            ],
            [
                'name' => 'Mangrove Kayaking Discovery',
                'category' => 'Kayaking',
                'description' => 'Explore calm mangrove routes with guide support, safety equipment, and wildlife observation stops.',
                'location' => 'Kuala Selangor',
                'price' => 120,
                'image_url' => 'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?auto=format&fit=crop&w=1200&q=80',
                'guide' => 'Puan Nadia',
                'meeting' => 'Kuala Selangor jetty',
            ],
            [
                'name' => 'Melaka Heritage Day Tour',
                'category' => 'Tour',
                'description' => 'A cultural day tour covering landmarks, local food stops, and guided storytelling for visitors.',
                'location' => 'Melaka City',
                'price' => 160,
                'image_url' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80',
                'guide' => 'Mr Kurniawan',
                'meeting' => 'KimHolidayTravel office',
            ],
        ];

        foreach ($activities as $data) {
            $activity = Activity::updateOrCreate(
                ['slug' => str($data['name'])->slug()->toString()],
                [
                    'name' => $data['name'],
                    'category' => $data['category'],
                    'description' => $data['description'],
                    'location' => $data['location'],
                    'price' => $data['price'],
                    'image_url' => $data['image_url'],
                    'status' => 'active',
                ]
            );

            for ($i = 1; $i <= 3; $i++) {
                $activity->schedules()->updateOrCreate(
                    [
                        'scheduled_date' => now()->addDays($i * 4)->toDateString(),
                        'start_time' => $i === 1 ? '07:00' : '09:00',
                    ],
                    [
                        'end_time' => $i === 1 ? '12:00' : '15:00',
                        'capacity' => 12 + ($i * 3),
                        'booked_count' => 0,
                        'status' => 'open',
                        'guide_name' => $data['guide'],
                        'meeting_point' => $data['meeting'],
                    ]
                );
            }
        }
    }
}
