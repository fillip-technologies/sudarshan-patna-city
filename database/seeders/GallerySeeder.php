<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

/**
 * Seeds Patna City photo albums in the `galleries` table so the homepage
 * Gallery Highlights, public `/gallery-view` page, and Admin > Manage Gallery
 * stay in sync and can be edited from the admin panel.
 * Run: php artisan db:seed --class=GallerySeeder
 */
class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $albums = [
            [
                'gallery_type' => 'Campus',
                'alt_text' => 'Campus Life & Assemblies',
                'description' => 'Morning assemblies, playground moments, guest felicitation ceremonies, and community outreach programmes on our Patna City campus.',
                'images' => [
                    'sudharsan-city-image/school-assembly-group.jpg',
                    'sudharsan-city-image/campus-playground.jpg',
                    'sudharsan-city-image/raksha-bandhan-police-group.jpg',
                    'sudharsan-city-image/raksha-bandhan-police-1.jpg',
                    'sudharsan-city-image/raksha-bandhan-police-2.jpg',
                    'sudharsan-city-image/felicitation-ceremony.jpg',
                    'sudharsan-city-image/magic-show.jpg',
                ],
            ],
            [
                'gallery_type' => 'Academics',
                'alt_text' => 'Academics & Science Exhibitions',
                'description' => 'Science exhibitions, practical laboratory sessions, hands-on biology demonstrations, and student academic achievements.',
                'images' => [
                    'sudharsan-city-image/science-exhibition.jpg',
                    'sudharsan-city-image/biology-model-class-1.jpg',
                    'sudharsan-city-image/biology-model-class-2.jpg',
                    'sudharsan-city-image/science-lab-practical-1.jpg',
                    'sudharsan-city-image/science-lab-practical-2.jpg',
                    'sudharsan-city-image/award-winners-students.jpg',
                    'sudharsan-city-image/certificate-distribution.jpg',
                ],
            ],
            [
                'gallery_type' => 'Culture & Festivals',
                'alt_text' => 'Cultural & Festival Celebrations',
                'description' => 'Dandiya celebrations, Diwali, Chhath Puja, Janmashtami, Independence Day programmes, and festive school moments.',
                'images' => [
                    'sudharsan-city-image/dandiya-celebration-group.jpg',
                    'sudharsan-city-image/dandiya-celebration-1.jpg',
                    'sudharsan-city-image/dandiya-celebration-2.jpg',
                    'sudharsan-city-image/dandiya-celebration-3.jpg',
                    'sudharsan-city-image/diwali-celebration.jpg',
                    'sudharsan-city-image/chhath-puja-celebration-1.jpg',
                    'sudharsan-city-image/chhath-puja-celebration-2.jpg',
                    'sudharsan-city-image/independence-day-dance.jpg',
                    'sudharsan-city-image/independence-day-1.jpg',
                    'sudharsan-city-image/janmashtami-celebration.jpg',
                    'sudharsan-city-image/mango-day-kids.jpg',
                ],
            ],
            [
                'gallery_type' => 'Sports & Activities',
                'alt_text' => 'Sports, Art & Co-Curricular Activities',
                'description' => 'Badminton, cultural dance performances, rangoli competitions, pre-primary activities, and student creative competitions.',
                'images' => [
                    'sudharsan-city-image/sports-badminton.jpg',
                    'sudharsan-city-image/cultural-dance-performance.jpg',
                    'sudharsan-city-image/rangoli-competition-1.jpg',
                    'sudharsan-city-image/rangoli-competition-2.jpg',
                    'sudharsan-city-image/kids-pool-party-1.jpg',
                    'sudharsan-city-image/kids-pool-party-2.jpg',
                    'sudharsan-city-image/photography-day-award-1.jpg',
                    'sudharsan-city-image/photography-day-award-2.jpg',
                ],
            ],
        ];

        foreach ($albums as $album) {
            $validImages = array_values(array_filter(
                $album['images'],
                fn (string $path) => is_file(public_path($path))
            ));

            Gallery::updateOrCreate(
                ['gallery_type' => $album['gallery_type']],
                [
                    'alt_text' => $album['alt_text'],
                    'description' => $album['description'],
                    'image_path' => $validImages,
                ]
            );
        }

        $this->command?->info('Patna City galleries in Admin > Manage Gallery: ' . Gallery::count());
    }
}
