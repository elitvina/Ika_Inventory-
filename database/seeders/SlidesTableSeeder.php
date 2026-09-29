<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Slide;

class SlidesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Slide::create([
            'images' => 'slide1.jpg',
            'caption_title' => 'Slide 1 Title',
            'caption_content' => 'Slide 1 Content',
        ]);

        Slide::create([
            'images' => 'slide2.jpg',
            'caption_title' => 'Slide 2 Title',
            'caption_content' => 'Slide 2 Content',
        ]);

        Slide::create([
            'images' => 'slide3.jpg',
            'caption_title' => 'Slide 3 Title',
            'caption_content' => 'Slide 3 Content',
        ]);
    }
}