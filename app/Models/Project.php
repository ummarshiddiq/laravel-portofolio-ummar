<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'description',
        'technology',
        'project_url',
        'is_featured'
    ];

    protected $casts = [
        'is_featured' => 'boolean'
    ];
}