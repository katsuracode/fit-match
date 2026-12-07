<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'profile_image',
    'area',
    'price',
    'duration',
    'message',
])]

class Trainer extends Model
{
    public const DURATIONS = [30, 45, 60, 90, 120];

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (! $this->profile_image) {
                    return 'https://placehold.co/300x300?text=No+Image';
                }

                return str_starts_with($this->profile_image, 'http')
                    ? $this->profile_image
                    : asset('storage/'.$this->profile_image);
            }
        );
    }
}
