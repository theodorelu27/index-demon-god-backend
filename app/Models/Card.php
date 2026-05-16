<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = [
        'card_code',
        'name_oracle',
        'name_en',
        'name_jp',
        'name_jp_reading',
        'type',
        'color',
        'is_revival',
        'is_contract',
        'cost',
        'reduction',
        'effect_raw',
        'effect_raw_jp',
        'symbols',
        'extra',
        'need_review',
    ];

    public function levels()
    {
        return $this->hasMany(CardLevel::class);
    }

    public function families()
    {
        return $this->belongsToMany(Family::class, 'card_family');
    }

    public function legality()
    {
        return $this->hasOne(CardLegality::class);
    }

    public function sets()
    {
        return $this->belongsToMany(Set::class, 'card_set')->withPivot('rarity', 'artist', 'flavor', 'flavor_jp', 'is_primary', 'image_path');
    }
}
