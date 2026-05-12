<?php

namespace App\Http\Controllers;

use App\Models\FoodStock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    //
    public function store(Request $request) {
        $request->validate([
            'food_id' => 'required|exists:foods,id',
            'quantity' => 'required|integer|min:1',
        ]);
    
        $stock = FoodStock::create($request->all());
        return response()->json($stock, 201);
    }
}
