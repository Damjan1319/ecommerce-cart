<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Controller za upravljanje proizvodima
 * 
 * Ova klasa sadrži metode za CRUD operacije nad proizvodima.
 * Svi endpoint-i zahtevaju autentifikaciju.
 */
class ProductController extends Controller
{
    /**
     * Vraća listu svih proizvoda.
     * 
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            // Učitavanje svih proizvoda sa paginacijom
            $products = Product::latest()->paginate(15);

            return response()->json([
                'success' => true,
                'data' => $products,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Greška pri učitavanju proizvoda.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Kreira novi proizvod.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        // Validacija ulaznih podataka
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Greška u validaciji podataka.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            // Kreiranje novog proizvoda
            $product = Product::create($validator->validated());

            return response()->json([
                'success' => true,
                'message' => 'Proizvod je uspešno kreiran.',
                'data' => $product,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Greška pri kreiranju proizvoda.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Vraća detalje određenog proizvoda.
     * 
     * @param string $id
     * @return JsonResponse
     */
    public function show(string $id): JsonResponse
    {
        try {
            $product = Product::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $product,
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Proizvod nije pronađen.',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Greška pri učitavanju proizvoda.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Ažurira postojeći proizvod.
     * 
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     */
    public function update(Request $request, string $id): JsonResponse
    {
        // Validacija ulaznih podataka
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0',
            'stock_quantity' => 'sometimes|required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Greška u validaciji podataka.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $product = Product::findOrFail($id);
            $product->update($validator->validated());

            // Provera niskog stanja zaliha nakon ažuriranja
            if ($product->isLowStock()) {
                // Dispatch job-a za slanje obaveštenja o niskom stanju
                \App\Jobs\SendLowStockNotification::dispatch($product);
            }

            return response()->json([
                'success' => true,
                'message' => 'Proizvod je uspešno ažuriran.',
                'data' => $product->fresh(),
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Proizvod nije pronađen.',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Greška pri ažuriranju proizvoda.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Briše proizvod.
     * 
     * @param string $id
     * @return JsonResponse
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $product = Product::findOrFail($id);
            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'Proizvod je uspešno obrisan.',
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Proizvod nije pronađen.',
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Greška pri brisanju proizvoda.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
