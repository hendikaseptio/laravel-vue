<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'title',
        'description',
        'view_count',
        'status',
        'options',
        'category',
        'tags',
        'color',
        'publish_date',
        'event_time',
        'image',
        'latitude',
        'longitude',
    ];

    // Pastikan JSON fields di-cast otomatis menjadi array
    protected $casts = [
        'options' => 'array',
        'tags'    => 'array',
        'publish_date' => 'date',
        'event_time'   => 'datetime',
        'latitude'     => 'float',
        'longitude'    => 'float',
    ];
}
