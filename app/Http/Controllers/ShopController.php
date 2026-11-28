<?php

namespace App\Http\Controllers;

use App\Models\College;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    // Home: search box, college buttons, featured products
    public function home(Request $request)
    {
        $q = trim($request->query('q', ''));

        return view('student.home', [
            'q'        => $q,
            'colleges' => College::orderBy('code')->get(),
            'products' => Product::where('name', 'like', "%$q%")->limit(8)->get(),
        ]);
    }

    // College page: products of one college, optionally filtered by category
    public function college(Request $request, College $college)
    {
        $cat = $request->query('cat', '');

        $products = $college->products()
            ->when($cat !== '', fn ($query) => $query->where('category', $cat))
            ->get();

        return view('student.college', compact('college', 'products', 'cat'));
    }

    // Product details with its sizes and stock
    public function product(Product $product)
    {
        $product->load('sizes');
        return view('student.product', compact('product'));
    }
}