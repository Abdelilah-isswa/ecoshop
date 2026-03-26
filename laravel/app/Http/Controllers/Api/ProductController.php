<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
//ProductController : lister/voir détails/filtrer par catégorie
class ProductController extends Controller
{

    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->paginate(10); // pagination simple
        return response()->json($products);
    }

    // Voir le détail d’un produit
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return response()->json($product);
    }

     public function store(Request $request) { abort(403); }
    public function update(Request $request, $id) { abort(403); }
    public function destroy($id) { abort(403); }

}