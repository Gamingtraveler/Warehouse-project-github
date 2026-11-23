<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Items extends Model
{
    use HasFactory;
    // Tambahkan baris ini:
    protected $fillable = ['supplier_id', 'item_name', 'quantity', 'entry_date', 'expiration_date'];
    public function supplier() 
    {
        return $this->belongsTo(Supplier::class);
    }
}