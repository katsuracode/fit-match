<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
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

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    #[Scope]
    protected function search(Builder $query, ?string $keyword): Builder
    {
        if (blank($keyword)) {
            return $query;
        }

        $keyword = '%'.addcslashes($keyword, '%_\\').'%';

        return $query->where(function (Builder $q) use ($keyword) {
            $q->where('name', 'like', $keyword)
                ->orWhere('message', 'like', $keyword);
        });
    }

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
