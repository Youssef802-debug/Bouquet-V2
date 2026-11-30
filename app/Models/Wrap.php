<?php

namespace App\Models;

use Database\Factories\WrapFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wrap extends Model
{
    /** @use HasFactory<WrapFactory> */
    use HasFactory;

    public function bouquets(): HasMany
    {
        return $this->hasMany(Bouquet::class);
    }
}
