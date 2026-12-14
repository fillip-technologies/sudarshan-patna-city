<?php

namespace Database\Seeders;

use App\Models\SchoolEvent;
use Illuminate\Database\Seeder;

/**
 * Seeds Patna City recent events / activities in the `school_event` table so the
 * homepage "Recent Activities" section, public `/events` pages, and Admin > Manage Events
 * stay in sync and can be edited from the admin panel.
 * Run: php artisan db:seed --class=EventSeeder
 */
class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title' => 'Annual Science Exhibition',
                'slider_img' => 'sudharsan-city-image/science-exhibition.jpg',
                'published_on' => '2026-12-05',
                'description' => "Students of Sudarshan Central School, Patna City showcased working science models, practical experiments, and creative innovations at the Annual Science Exhibition.\n\nParents, teachers, and guests interacted with young presenters as they explained concepts in renewable energy, everyday physics, biology, and environmental conservation, nurturing curiosity and hands-on scientific thinking.",
            ],
            [
                'title' => 'Dandiya & Cultural Celebration',
                'slider_img' => 'sudharsan-city-image/dandiya-celebration-group.jpg',
                'published_on' => '2026-11-20',
                'description' => "A vibrant celebration of Indian tradition, rhythm, and togetherness on the Patna City campus.\n\nStudents dressed in colourful festive attire performed group dandiya and folk dances, celebrating cultural heritage, teamwork, and joyful community spirit.",
            ],
            [
                'title' => 'Campus Badminton & Sports',
                'slider_img' => 'sudharsan-city-image/sports-badminton.jpg',
                'published_on' => '2026-11-05',
                'description' => "Students took part in lively badminton matches and outdoor physical fitness activities on the school ground.\n\nTrue to our sports philosophy—that every child is a winner when they participate, learn, and give their best—the event promoted agility, discipline, and healthy sportsmanship.",
            ],
            [
                'title' => 'Diwali & Rangoli Celebration',
                'slider_img' => 'sudharsan-city-image/diwali-celebration.jpg',
                'published_on' => '2026-10-15',
                'description' => "The campus lit up with festive creativity as students participated in rangoli-making, diya decoration, and cultural assemblies highlighting the values of kindness, light, and harmony.",
            ],
            [
                'title' => 'Independence Day Cultural Programme',
                'slider_img' => 'sudharsan-city-image/independence-day-dance.jpg',
                'published_on' => '2026-08-15',
                'description' => "Sudarshan Central School, Patna City commemorated Independence Day with flag hoisting, patriotic songs, speeches, and inspiring cultural dance performances celebrating national unity and pride.",
            ],
            [
                'title' => 'Felicitation & Award Ceremony',
                'slider_img' => 'sudharsan-city-image/felicitation-ceremony.jpg',
                'published_on' => '2026-07-25',
                'description' => "Outstanding students and achievers were honoured on stage for their dedication across academics, cultural activities, and co-curricular competitions, encouraging every learner to strive for excellence.",
            ],
        ];

        foreach ($events as $event) {
            SchoolEvent::updateOrCreate(
                ['title' => $event['title']],
                [
                    'slider_img' => $event['slider_img'],
                    'published_on' => $event['published_on'],
                    'description' => $event['description'],
                ]
            );
        }

        $this->command->info('Patna City events in Admin > Manage Events: ' . SchoolEvent::count());
    }
}
