<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;

/**
 * Seeds the 6 Patna City hero slides in Admin > Manage Slider (`slider_img` table).
 * Photos already in the table are left as they are; a hero video row is not touched.
 * Run: php artisan db:seed --class=SliderSeeder
 */
class SliderSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            ['1-school-assembly-group', 'Sudarshan Central School, Patna City', 'Nurturing Young Minds, Building Bright Futures'],
            ['2-dandiya-celebration-group', 'Dandiya Celebration', 'Celebrating culture, joy and togetherness'],
            ['3-award-winners-students', 'Award Winning Students', 'Education for Excellence, Values for Life!'],
            ['4-cultural-dance-performance', 'Cultural Dance Performance', 'Where every child discovers their talent'],
            ['5-science-exhibition', 'Science Exhibition', 'Curiosity. Creativity. Confidence.'],
            ['6-independence-day-dance', 'Independence Day Celebration', 'Learn Today, Lead Tomorrow!'],
        ];

        foreach ($slides as [$file, $title, $description]) {
            $path = "image/Home Page/patna-city-hero-{$file}.jpg";
            if (is_file(public_path($path))) {
                Slider::firstOrCreate(['slider_img' => $path], compact('title', 'description'));
            }
        }

        $this->command->info('Hero media in Admin > Slider: ' . Slider::count());
    }
}
