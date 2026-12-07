<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    protected $fillable = [
        'name',
        'profile_image',
        'area',
        'price',
        'message',
    ];

    public function getImageUrlAttribute(): string
    {
        if (! $this->profile_image) {
            return 'https://placehold.co/300x300?text=No+Image';
        }

        return str_starts_with($this->profile_image, 'http')
            ? $this->profile_image
            : asset('storage/'.$this->profile_image);
    }
}
