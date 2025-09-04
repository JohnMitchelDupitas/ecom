<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Order;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $product = Product::lockForUpdate()->findOrFail($request->product_id);

                if ($product->stock < $request->quantity) {
                    throw new \Exception("Not enough stock available.");
                }

                // Create order
                Order::create([
                    'product_id' => $request->product_id,
                    'quantity'   => $request->quantity,
                ]);

                // Deduct stock
                $product->decrement('stock', $request->quantity);
            });

            return response()->json(['message' => 'Order placed successfully!'], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function finalizeTransaction(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                foreach ($request->items as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                    if ($product->stock < $item['quantity']) {
                        throw new \Exception("Not enough stock for {$product->name}. Available: {$product->stock}");
                    }

                    // Create order
                    Order::create([
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                    ]);

                    // Deduct stock
                    $product->decrement('stock', $item['quantity']);
                }
            });

            return response()->json([
                'message' => 'Transaction completed successfully!',
                'total_items' => count($request->items)
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function products()
    {
        return Product::all();
    }

    public function orders()
    {
        return Order::with('product')->get();
    }
}
