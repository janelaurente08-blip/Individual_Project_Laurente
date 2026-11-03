<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'product',
    'description',
    'status',
    'user_id',
])]
class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product',
        'description',
        'status',
        'user_id',
    ];
}
