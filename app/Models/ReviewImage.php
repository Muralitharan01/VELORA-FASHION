<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewImage extends Model
{
    protected $fillable = ['review_id', 'path'];

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }
}