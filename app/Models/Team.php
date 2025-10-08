<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'room_id', 'place'];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
