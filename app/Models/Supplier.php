<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <-- Tambahkan ini
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory; // <-- Tambahkan ini

    protected $fillable = ['name', 'location'];

    public function items()
    {
        return $this->hasMany(Items::class, 'supplier_id');   
     }
}