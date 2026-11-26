<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    protected $fillable = [
        'item_id',
        'quantity',
        'type',
        'date',
        'notes',
    ];

    public function item()
    {
        return $this->belongsTo(Items::class, 'item_id');
    }
}
