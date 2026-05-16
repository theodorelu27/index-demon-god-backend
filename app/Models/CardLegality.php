<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CardLegality extends Model
{
    protected $primaryKey = 'card_id';
    public $incrementing = false;

    public function card()
    {
        return $this->belongsTo(Card::class);
    }
}
