<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    // Tambahkan baris ini untuk memberi izin pengisian data:
    protected $fillable = ['name', 'location'];

    // (Biarkan fungsi public function items() yang sudah ada di bawahnya)
    public function items() 
    {
        return $this->hasMany(items::class);
    }
}
