<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'max_capacity', 'is_active', 'can_set_custom_place'];

    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }
}
