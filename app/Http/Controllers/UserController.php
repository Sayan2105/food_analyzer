<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //

    public function hello(){
        return response()->json([
            'message' => 'Hello World'
        ]);
    }

    public function greet(Request $request){
        $name = $request->input('name');

        return response()->json([
            'message' => 'Hello ' . $name
        ]);
    }
}
