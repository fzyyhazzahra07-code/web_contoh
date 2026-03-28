<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'title',
        'artist',
        'year',
        'thumbnail',
        'youtube_link',
        'description'
    ];
}
