<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Foods;
use App\Http\Requests\FoodRequest;

class FoodController extends Controller
{
    //
    public function store(FoodRequest $request){
        $food = Foods::create($request->all());
        return response()->json($food, 201);
    }

    public function index(FoodRequest $request){
        $foods = Foods::all();
        return response()->json($foods);
    }

    public function show(FoodRequest $request, $id){
        $food = Foods::findOrFail($id);
        return response()->json($food);
    }

    public function update(FoodRequest $request, $id){
        $allowed = ['name', 'calories', 'protein', 'carbs', 'fats', 'fiber'];
        $unknown = array_diff(array_keys($request->all()), $allowed);

        if (!empty($unknown)) {
            return response()->json([
                'error' => 'Unknown fields: ' . implode(', ', $unknown)
            ], 422);
        }

        $food = Foods::findOrFail($id);
        $food->update($request->all());
        return response()->json($food);
    }

    public function destroy(FoodRequest $request, $id){
        $food = Foods::findOrFail($id);
        $food->delete();
        return response()->json([
            'message' => 'Food deleted successfully'
        ]);
    }

    public function filter(Request $request){
        $query = Foods::query();

        if($request->has('name')){
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if($request->has('sort_by')){
            $dir = $request->get('order', 'asc');
            $query->orderBy($request->sort_by, $dir);
        }

        return response()->json($query->get());
    }
}
