<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Family extends Model
{
    protected $fillable = [
        'name',
        'name_jp',
        'name_jp_reading',
    ];

    public function cards()
    {
        return $this->belongsToMany(Card::class, 'card_family');
    }
}
