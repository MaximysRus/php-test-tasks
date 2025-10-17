<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\Response;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Про пагинацию ничего не сказано, возвращаю всё
        $products = Product::all();

        return response()->json($products, Response::HTTP_OK);
    }

    public function store(Request $request)
    {
        // Предположим функция доступна только админам
        if (Gate::denies('access-admin')) {
            abort(403);
        }

        $validatedData = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'art' => ['required', 'integer', 'min:0'],
            'count' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'integer', 'min:0'],
        ]);
        
        $product = Product::create($validatedData);

        return response()->json($product, Response::HTTP_OK);
    }

    public function update($id)
    {
        $item = Item::findOrFail($id);

        // Предположим функция доступна только админам
        if (Gate::denies('access-admin')) {
            abort(403);
        }

        $validatedData = $request->validate([
            'name' => ['sometimes', 'string', 'min:3', 'max:255'],
            'art' => ['sometimes', 'integer', 'min:0'],
            'count' => ['sometimes', 'integer', 'min:0'],
            'price' => ['sometimes', 'integer', 'min:0'],
        ]);

        $item->update($validatedData);

        return response()->json('Succesufully updated', Response::HTTP_OK);
    }
    
    
    public function delete($id)
    {
        $item = Item::findOrFail($id);
        
        // Предположим функция доступна только админам
        if (Gate::denies('access-admin')) {
            abort(403);
        }
        
        $item->delete();

        return response()->json('Succesufully deleted', Response::HTTP_OK);
    }

}
