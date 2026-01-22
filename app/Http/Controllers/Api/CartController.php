<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\NotificationLog;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

/**
 * Cart Management Controller
 * 
 * This class contains methods for managing user cart.
 * All operations are tied to the currently authenticated user.
 */
class CartController extends Controller
{
    // Middleware is defined in routes/api.php, not in constructor

    /**
     * Returns all cart items for the currently authenticated user.
     * 
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            // Load all cart items with products
            $cartItems = CartItem::with('product')
                ->where('user_id', Auth::id())
                ->latest()
                ->get();

            // Calculate total price
            $total = $cartItems->sum(function ($item) {
                return $item->total;
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'items' => $cartItems,
                    'total' => $total,
                    'items_count' => $cartItems->count(),
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading cart.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Adds a product to cart or increases quantity if it already exists.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        // Validate input data
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $product = Product::findOrFail($request->product_id);

            // Check if product is in stock
            if (!$product->isInStock()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product is out of stock.',
                ], 400);
            }

            // Check if there are enough products in stock
            if ($product->stock_quantity < $request->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock. Available: ' . $product->stock_quantity,
                ], 400);
            }

            // Check if user already has this product in cart
            $cartItem = CartItem::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->first();

            if ($cartItem) {
                // Update quantity
                $newQuantity = $cartItem->quantity + $request->quantity;

                // Check if new quantity exceeds available stock
                if ($product->stock_quantity < $newQuantity) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Insufficient stock. Available: ' . $product->stock_quantity . ', Already in cart: ' . $cartItem->quantity,
                    ], 400);
                }

                $cartItem->quantity = $newQuantity;
                $cartItem->save();
            } else {
                // Create new cart item
                $cartItem = CartItem::create([
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                    'quantity' => $request->quantity,
                ]);
            }

            // Load product for response
            $cartItem->load('product');

            return response()->json([
                'success' => true,
                'message' => 'Product successfully added to cart.',
                'data' => $cartItem,
            ], 201);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found.',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error adding product to cart.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Returns a specific cart item.
     * 
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        try {
            $cartItem = CartItem::with('product')
                ->where('user_id', Auth::id())
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $cartItem,
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found.',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading cart item.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Updates the quantity of a product in the cart.
     * 
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(Request $request, string $id): JsonResponse
    {
        // Validate input data
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $cartItem = CartItem::with('product')
                ->where('user_id', Auth::id())
                ->findOrFail($id);

            $product = $cartItem->product;

            // Check if there are enough products in stock
            if ($product->stock_quantity < $request->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock. Available: ' . $product->stock_quantity,
                ], 400);
            }

            // Update quantity
            $cartItem->quantity = $request->quantity;
            $cartItem->save();

            return response()->json([
                'success' => true,
                'message' => 'Quantity successfully updated.',
                'data' => $cartItem->fresh(['product']),
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found.',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating quantity.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Removes a product from the cart.
     * 
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $cartItem = CartItem::where('user_id', Auth::id())
                ->findOrFail($id);

            $cartItem->delete();

            return response()->json([
                'success' => true,
                'message' => 'Product successfully removed from cart.',
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found.',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error removing product from cart.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Processes the cart - purchase simulation.
     * Creates sales and decreases stock levels.
     * 
     * @return JsonResponse
     */
    public function checkout(): JsonResponse
    {
        try {
            return DB::transaction(function () {
                // Load all cart items
                $cartItems = CartItem::with('product')
                    ->where('user_id', Auth::id())
                    ->get();

                if ($cartItems->isEmpty()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Cart is empty.',
                    ], 400);
                }

                // Check stock levels and create sales
                $sales = [];
                foreach ($cartItems as $cartItem) {
                    $product = $cartItem->product;

                    // Check if there are enough products in stock
                    if ($product->stock_quantity < $cartItem->quantity) {
                        throw new \Exception('Insufficient stock: ' . $product->name);
                    }

                    // Decrease stock levels
                    $product->decreaseStock($cartItem->quantity);

                    // Create sale
                    $sale = Sale::create([
                        'product_id' => $product->id,
                        'user_id' => Auth::id(),
                        'quantity' => $cartItem->quantity,
                        'price' => $product->price,
                        'total' => $cartItem->quantity * $product->price,
                    ]);

                    $sales[] = $sale;

                    // Check for low stock after sale
                    $productAfterSale = $product->fresh();
                    if ($productAfterSale->isLowStock()) {
                        // Log notification immediately (so it appears on dashboard even if queue worker is not running)
                        NotificationLog::create([
                            'type' => 'low_stock',
                            'title' => 'Low Stock Alert: ' . $productAfterSale->name,
                            'message' => "Product '{$productAfterSale->name}' has low stock. Only {$productAfterSale->stock_quantity} unit(s) remaining.",
                            'product_id' => $productAfterSale->id,
                            'status' => 'pending',
                        ]);

                        // Dispatch job to send email notification
                        \App\Jobs\SendLowStockNotification::dispatch($productAfterSale);
                        Log::info("Low stock detected for product: {$productAfterSale->name} ({$productAfterSale->stock_quantity} units). Notification logged and job dispatched.");
                    }
                }

                // Delete all cart items
                CartItem::where('user_id', Auth::id())->delete();

                return response()->json([
                    'success' => true,
                    'message' => 'Purchase successfully completed.',
                    'data' => [
                        'sales' => $sales,
                        'total' => collect($sales)->sum('total'),
                    ],
                ], 200);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error processing purchase.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
