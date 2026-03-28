<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Video;

class VideoSeeder extends Seeder
{
    public function run(): void
    {
        Video::create([
            'title' => 'Ruang Rindu - Official Music Video',
            'artist' => 'Fauziyyah Azzahra',
            'year' => 2024,
            'thumbnail' => 'video-thumbnails/video1.jpg',
            'youtube_link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'description' => 'Official music video for "Ruang Rindu" - A story about longing and hope.'
        ]);

        Video::create([
            'title' => 'Menari Dengan Bayang - Live Session',
            'artist' => 'Fauziyyah Azzahra',
            'year' => 2024,
            'thumbnail' => 'video-thumbnails/video2.jpg',
            'youtube_link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'description' => 'Live acoustic performance of "Menari Dengan Bayang"'
        ]);

        Video::create([
            'title' => 'Cinta Dalam Diam - Lyric Video',
            'artist' => 'Fauziyyah Azzahra',
            'year' => 2023,
            'thumbnail' => 'video-thumbnails/video3.jpg',
            'youtube_link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'description' => 'Official lyric video for "Cinta Dalam Diam"'
        ]);
    }
}
