<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title', 'description', 'image',
        'tech_stack', 'live_url', 'github_url',
        'is_featured', 'sort_order'
    ];

    protected $casts = [
        'tech_stack' => 'array',     // JSON ko automatically array mein convert karega
        'is_featured' => 'boolean',
    ];
}
