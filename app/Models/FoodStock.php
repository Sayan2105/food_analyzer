<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodStock extends Model
{
    //
    protected $table = 'food_stock';
    protected $fillable = ['food_id', 'quantity'];
}
