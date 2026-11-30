<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Bouquet extends Model
{
    public function wrap(): BelongsTo
    {
        return $this->belongsTo(Wrap::class);
    }

    public function flowers(): BelongsToMany
    {
        return $this->belongsToMany(Flower::class, 'flower_bouquets')->withTimestamps();
    }
}
