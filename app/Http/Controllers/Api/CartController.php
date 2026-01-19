<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Controller za upravljanje korpom
 * 
 * Ova klasa sadrži metode za upravljanje korpom korisnika.
 * Sve operacije su vezane za trenutno prijavljenog korisnika.
 */
class CartController extends Controller
{
    /**
     * Konstruktor - primenjuje auth middleware.
     */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * Vraća sve stavke korpe trenutno prijavljenog korisnika.
     * 
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            // Učitavanje svih stavki korpe sa proizvodima
            $cartItems = CartItem::with('product')
                ->where('user_id', Auth::id())
                ->latest()
                ->get();

            // Izračunavanje ukupne cene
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
                'message' => 'Greška pri učitavanju korpe.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Dodaje proizvod u korpu ili povećava količinu ako već postoji.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        // Validacija ulaznih podataka
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Greška u validaciji podataka.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $product = Product::findOrFail($request->product_id);

            // Provera da li je proizvod na stanju
            if (!$product->isInStock()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Proizvod nije na stanju.',
                ], 400);
            }

            // Provera da li postoji dovoljno proizvoda na stanju
            if ($product->stock_quantity < $request->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nedovoljno proizvoda na stanju. Dostupno: ' . $product->stock_quantity,
                ], 400);
            }

            // Provera da li korisnik već ima ovaj proizvod u korpi
            $cartItem = CartItem::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->first();

            if ($cartItem) {
                // Ažuriranje količine
                $newQuantity = $cartItem->quantity + $request->quantity;

                // Provera da li nova količina prelazi dostupno stanje
                if ($product->stock_quantity < $newQuantity) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Nedovoljno proizvoda na stanju. Dostupno: ' . $product->stock_quantity . ', Već u korpi: ' . $cartItem->quantity,
                    ], 400);
                }

                $cartItem->quantity = $newQuantity;
                $cartItem->save();
            } else {
                // Kreiranje nove stavke
                $cartItem = CartItem::create([
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                    'quantity' => $request->quantity,
                ]);
            }

            // Učitavanje sa proizvodom za vraćanje
            $cartItem->load('product');

            return response()->json([
                'success' => true,
                'message' => 'Proizvod je uspešno dodat u korpu.',
                'data' => $cartItem,
            ], 201);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Proizvod nije pronađen.',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Greška pri dodavanju proizvoda u korpu.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Vraća određenu stavku korpe.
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
                'message' => 'Stavka korpe nije pronađena.',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Greška pri učitavanju stavke korpe.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Ažurira količinu proizvoda u korpi.
     * 
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(Request $request, string $id): JsonResponse
    {
        // Validacija ulaznih podataka
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Greška u validaciji podataka.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $cartItem = CartItem::with('product')
                ->where('user_id', Auth::id())
                ->findOrFail($id);

            $product = $cartItem->product;

            // Provera da li postoji dovoljno proizvoda na stanju
            if ($product->stock_quantity < $request->quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nedovoljno proizvoda na stanju. Dostupno: ' . $product->stock_quantity,
                ], 400);
            }

            // Ažuriranje količine
            $cartItem->quantity = $request->quantity;
            $cartItem->save();

            return response()->json([
                'success' => true,
                'message' => 'Količina je uspešno ažurirana.',
                'data' => $cartItem->fresh(['product']),
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Stavka korpe nije pronađena.',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Greška pri ažuriranju količine.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Uklanja proizvod iz korpe.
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
                'message' => 'Proizvod je uspešno uklonjen iz korpe.',
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Stavka korpe nije pronađena.',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Greška pri uklanjanju proizvoda iz korpe.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Procesira korpu - simulacija kupovine.
     * Kreira prodaje i smanjuje stanje zaliha.
     * 
     * @return JsonResponse
     */
    public function checkout(): JsonResponse
    {
        try {
            return DB::transaction(function () {
                // Učitavanje svih stavki korpe
                $cartItems = CartItem::with('product')
                    ->where('user_id', Auth::id())
                    ->get();

                if ($cartItems->isEmpty()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Korpa je prazna.',
                    ], 400);
                }

                // Provera stanja zaliha i kreiranje prodaja
                $sales = [];
                foreach ($cartItems as $cartItem) {
                    $product = $cartItem->product;

                    // Provera da li postoji dovoljno proizvoda na stanju
                    if ($product->stock_quantity < $cartItem->quantity) {
                        throw new \Exception('Nedovoljno proizvoda na stanju: ' . $product->name);
                    }

                    // Smanjenje stanja zaliha
                    $product->decreaseStock($cartItem->quantity);

                    // Kreiranje prodaje
                    $sale = Sale::create([
                        'product_id' => $product->id,
                        'user_id' => Auth::id(),
                        'quantity' => $cartItem->quantity,
                        'price' => $product->price,
                        'total' => $cartItem->quantity * $product->price,
                    ]);

                    $sales[] = $sale;

                    // Provera niskog stanja zaliha nakon prodaje
                    if ($product->fresh()->isLowStock()) {
                        \App\Jobs\SendLowStockNotification::dispatch($product->fresh());
                    }
                }

                // Brisanje svih stavki iz korpe
                CartItem::where('user_id', Auth::id())->delete();

                return response()->json([
                    'success' => true,
                    'message' => 'Kupovina je uspešno završena.',
                    'data' => [
                        'sales' => $sales,
                        'total' => collect($sales)->sum('total'),
                    ],
                ], 200);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Greška pri procesiranju kupovine.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
