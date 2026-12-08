<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'trainer_id',
    'reserved_at',
    'name',
    'email',
    'note',
    'status',

])]

class Reservation extends Model
{
    protected function casts(): array
    {

        return [
            'reserved_at' => 'datetime',
        ];
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class);
    }

    protected function endAt(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->reserved_at->copy()->addMinutes($this->trainer->duration)
        );
    }
}
