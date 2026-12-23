<?php

namespace Database\Seeders;

use App\Models\MediaCoverage;
use Illuminate\Database\Seeder;

/**
 * Adds the first 9 newspaper clippings to Admin > Media Coverage. Titles are the printed headlines.
 * Newspaper and date are filled only where they can be read on the clipping; the rest can be added in Admin.
 * Run: php artisan db:seed --class=MediaCoverageSeeder
 */
class MediaCoverageSeeder extends Seeder
{
    public function run(): void
    {
        // Oldest first: the last one added is shown first on the homepage
        $items = [
            ['mehndi-competition-dainik-bhaskar.jpg', 'मेहंदी प्रतियोगिता में दिखी बच्चों की प्रतिभा', 'Dainik Bhaskar', '2025-07-27', 'Students showed their talent in the Mehndi and Mango Day competition.'],
            ['mehndi-competition-report.jpg', 'मेहंदी प्रतियोगिता में दिखी बच्चों की प्रतिभा', null, null, 'Children dressed as different varieties of mango, and participants were awarded prizes.'],
            ['mango-day-children.jpg', 'बच्चों ने धरे आम के रूप', null, null, 'Young children dressed as mangoes for Mango Day at the school.'],
            ['mango-day-mehndi-competition.jpg', 'सुदर्शन सेंट्रल स्कूल व सुदर्शन किड्स में मैंगो डे व मेंहदी प्रतियोगिता का आयोजन', null, null, 'Mango Day and Mehndi competition at Sudarshan Central School and Sudarshan Kids.'],
            ['dandiya-competition.jpg', 'सुदर्शन सेंट्रल स्कूल में डांडिया प्रतियोगिता का आयोजन', null, null, 'Students celebrated Shardiya Navratri with a tableau and dandiya dance.'],
            ['science-exhibition-dastak-prabhat.jpg', 'सुदर्शन सेंट्रल स्कूल में लगाई गई विज्ञान प्रदर्शनी ने उपस्थित जनों का मनमोहा', 'Dastak Prabhat', null, 'Students presented working models and innovations at the school science exhibition.'],
            ['sawan-mahotsav.jpg', 'Sawan Mahotsav Celebrated at Sudarshan Kids', null, null, 'Children and guardians joined the Sawan Mahotsav programme with dance, songs and competitions on 21 August 2026.'],
            ['science-exhibition-english.jpg', 'Science exhibition organised at Sudarshan Central School', null, null, 'Students displayed models of the Taj Mahal, Kedarnath Temple, Golghar, Eiffel Tower and Parliament House.'],
            ['science-exhibition-models.jpg', 'विज्ञान प्रदर्शनी में मॉडल रचना का किया प्रदर्शन', null, null, 'Guests viewed science models and famous monuments made by our students at the science exhibition.'],
        ];

        foreach ($items as [$file, $title, $newspaper, $published_on, $description]) {
            if (is_file(public_path('media/' . $file))) {
                MediaCoverage::firstOrCreate(['image' => 'media/' . $file], compact('title', 'newspaper', 'published_on', 'description'));
            }
        }

        $this->command->info('Media coverage items: ' . MediaCoverage::count());
    }
}
