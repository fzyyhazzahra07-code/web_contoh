<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        Gallery::create([
            'image' => 'gallery/gallery1.jpg',
            'title' => 'Studio Session 2024'
        ]);

        Gallery::create([
            'image' => 'gallery/gallery2.jpg',
            'title' => 'Live Performance'
        ]);

        Gallery::create([
            'image' => 'gallery/gallery3.jpg',
            'title' => 'Behind The Scene'
        ]);
    }
}
