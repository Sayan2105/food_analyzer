<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\FoodStock;
use App\Models\Foods;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    
    public function store(Request $request) {
        $request->validate([
            'items' => 'required | array',
            'items.*.food_id' => 'required | exists:foods,id',
            'items.*.quantity' => 'required | integer | min:1',
        ]);
    
        try {
            $result = DB::transaction(function () use ($request) {
                $total = 0;
                $orderItems = [];
    
                foreach ($request->items as $item) {
                    $food = Foods::findOrFail($item['food_id']);
                    $stock = FoodStock::where('food_id', $item['food_id'])->first();
    
                    if (!$stock || $stock->quantity < $item['quantity']) {
                        throw new \Exception("Insufficient stock for: " . $food->name);
                    }
    
                    $total += $food->price * $item['quantity'];
                    $orderItems[] = [
                        'food_id' => $food->id,
                        'quantity' => $item['quantity'],
                        'price' => $food->price,
                    ];
                }
    
                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'total_amount' => $total,
                    'status' => 'confirmed',
                ]);

                // \Log::info('Order created: ' . $order->id);
                // \Log::info('Order items: ' . json_encode($orderItems));
                    
                foreach ($orderItems as $item) {
                    $item['order_id'] = $order->id;
                    OrderItem::create($item);
    
                    FoodStock::where('food_id', $item['food_id'])
                        ->decrement('quantity', $item['quantity']);
                }
    
                return $order;
            });
    
            return response()->json($result, 201);
    
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function index(Request $request){
        $orders = Order::where('user_id', $request->user()->id)->with('items.food')->get();

        return response()->json($orders);
    }
}
