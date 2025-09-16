<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class StockController extends Controller
{
    public function lowerStock()
    {
        // Fetch products with stock less than or equal to 10
        $products = Product::where('stock', '<=', 10)->get();

        // Return the view with the products data
        return view('backend.ui.stock.lowerstock', compact('products'));
    }
}
