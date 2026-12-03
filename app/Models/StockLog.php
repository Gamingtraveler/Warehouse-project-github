<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'type',
        'quantity',
        'date',
        'notes',
    ];

    public function item()
    {
        return $this->belongsTo(Items::class, 'item_id');
    }
}