<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'promo_type',
        'promo_value',
        'start_date',
        'end_date',
        'is_active',
    ];
    
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}