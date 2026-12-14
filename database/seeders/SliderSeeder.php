<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;

/**
 * Seeds the Patna City hero video in Admin > Slider (`slider_img` table) so it can be
 * previewed, replaced, or removed directly from the admin panel.
 * Run: php artisan db:seed --class=SliderSeeder
 */
class SliderSeeder extends Seeder
{
    public function run(): void
    {
        if (is_file(public_path('video/hero-video.mp4'))) {
            Slider::where('slider_img', 'like', 'image/Home Page/patna-city-hero-%')->delete();

            Slider::updateOrCreate(
                ['slider_img' => 'video/hero-video.mp4'],
                [
                    'title' => 'Hero Video — Sudarshan Central School, Patna City',
                    'description' => 'Homepage hero background video.',
                ]
            );
        }

        $this->command->info('Hero media in Admin > Slider: ' . Slider::count());
    }
}
