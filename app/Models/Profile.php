<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name',
        'bio',
        'avatar',
        'cover_image',
        'instagram_url',
        'twitter_url',
        'youtube_url',
        'spotify_url'
    ];
}
