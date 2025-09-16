<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class FrontendController extends Controller
{
    public function index()
    {
        $brands = Brand::all();
        $products = Product::ORDERBY('id', 'DESC')->get();
        return view('frontend.ui.index', compact('brands', 'products'));

    }
    // public function product()
    // {
    //     $products = Product::all();
    //     return view('frontend.ui.product', compact('products'));
    // }

    public function productpage( Request $request)
    {
        $query = Product::query();

        if ($request->has('category')) {
            $category = explode(',', $request->input('category'));
            $query->whereHas('category', function($q) use ($category) {
                $q->where('slug', $category);
            });
        }
        if ($request->filled('min_price')) {
        $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->get();
        $categories = Category::all();

        return view('frontend.ui.product', compact('products', 'categories'));
        // return view('frontend.ui.product', compact('products'));
    }
    public function show()
    {
        // $product = Product::findOrFail($id);
        // $categories = Category::all();
        // $brands = Brand::all();

        return view('frontend.ui.detial');
    }

    public function cart() {
        return view('frontend.ui.cart');
        
    }
    public function about() {
        return view('frontend.ui.about');
        
    }
    public function contact() {
        return view('frontend.ui.contact');
        
    }
    


//     public function show($id)
// {
//     $product = Product::findOrFail($id);
//     $categories = Category::all();
//     $brands = Brand::all();

//     return view('frontend.ui.product_details', compact('product', 'categories', 'brands'));
// }
}
