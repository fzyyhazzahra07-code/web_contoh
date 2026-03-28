<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        Profile::create([
            'name' => 'Fauziyyah Azzahra',
            'bio' => 'Singer-Songwriter | Music Producer | Storyteller through music and visuals',
            'avatar' => 'avatars/default.jpg',
            'cover_image' => 'covers/default.jpg',
            'instagram_url' => 'https://instagram.com/fauziyyah',
            'twitter_url' => 'https://twitter.com/fauziyyah',
            'youtube_url' => 'https://youtube.com/@fauziyyah',
            'spotify_url' => 'https://open.spotify.com/artist/fauziyyah'
        ]);
    }
}
