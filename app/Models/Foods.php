<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Foods extends Model
{
    //
    protected $fillable = ['name', 'calories', 'protein', 'carbs', 'fats', 'fiber', 'sugar', 'remark', 'price'];
}
