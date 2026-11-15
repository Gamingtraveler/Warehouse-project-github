<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class items extends Model
{
    // Tambahkan baris ini:
    protected $fillable = ['supplier_id', 'item_name', 'quantity', 'entry_date', 'expiration_date'];

    public function supplier() 
    {
        return $this->belongsTo(Supplier::class);
    }
}