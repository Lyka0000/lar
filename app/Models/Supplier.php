<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = ['fruit_id', 'name', 'phone'];

    public function fruit()
    {
        return $this->belongsTo(Fruit::class);
    }
}
