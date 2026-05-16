<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Set extends Model
{
    protected $fillable = [
        'set_code',
        'set_name',
        'set_name_jp',
        'block',
    ];

    public function cards()
    {
        return $this->belongsToMany(Card::class, 'card_set')->withPivot('rarity', 'artist', 'flavor', 'flavor_jp', 'is_primary', 'image_path');
    }
}
