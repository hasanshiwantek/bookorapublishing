<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'short_title',
        'slug',
        'title',
        'author',
        'description',
        'published_date',
        'publisher',
        'button_url',
        'cover_image',
        'publish_status',
    ];

    protected $casts = [
        'published_date' => 'date',
    ];
}
