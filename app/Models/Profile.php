<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name',
        'headline',
        'bio',
        'email',
        'phone',
        'location',
        'university',
        'major',
        'photo_url',
        'github_url'
    ];
}