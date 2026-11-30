<?php

namespace App\Models;

use Database\Factories\FlowerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Flower extends Model
{
    /** @use HasFactory<FlowerFactory> */
    use HasFactory;

    public function bouquets(): BelongsToMany
    {
        return $this->belongsToMany(Bouquet::class, 'flower_bouquets')->withTimestamps();
    }
}
