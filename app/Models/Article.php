<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'title',
        'description',
        'content',
        'url',
        'author',
        'source',
        'published_at',
        'category',
        'image_url',
    ];
}
