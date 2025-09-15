<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        return view('backend.ui.product.list', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $brands = Brand::all();
        $categories = Category::all();
        return view('backend.ui.product.create' , compact('brands','categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'productName' => 'required|string|max:255',
            'productDescription' => 'required|string',
            'productPrice' => 'required|numeric',
            'productStock' => 'required|integer|min:1',
            'productCategory' => 'required|exists:categories,id',
            'productBand' => 'required|exists:brands,id',
            'productImage' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle file upload
        

        $product = new Product();
        $product->name = $request->productName;
        $product->price = $request->productPrice;
        $product->stock = $request->productStock;
        $product->category_id = $request->productCategory;
        $product->brand_id = $request->productBand;
        $product->description = $request->productDescription;
        
        if ($request->hasFile('productImage')) {
            $image_path = $request->file('productImage');
            $imageName = time() . '.' . $image_path->getClientOriginalExtension();
            $uploadPath = public_path('images/products');
            $image_path->move($uploadPath, $imageName);
            $product->image_path = 'images/products/' . $imageName;
        }
        $product->save();


        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('backend.ui.product.deail' , compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $brands = Brand::all();
        $categories = Category::all();
        return view('backend.ui.product.edit', compact('product' , 'brands','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'productName' => 'required|string|max:255',
            'productDescription' => 'required|string',
            'productPrice' => 'required|numeric',
            'productStock' => 'required|integer|min:1',
            'productCategory' => 'required|exists:categories,id',
            'productBand' => 'required|exists:brands,id',
            'productImage' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if ($request->hasFile('productImage')) {
            // Delete the old image if it exists
            if ($product->image_path && file_exists(public_path($product->image_path))) {
                unlink(public_path($product->image_path));
            }
        }
        $product->update([
            'name' => $request->productName,
            'description' => $request->productDescription,
            'price' => $request->productPrice,
            'stock' => $request->productStock,
            'category_id' => $request->productCategory,
            'brand_id' => $request->productBand,
            'image_path' => $request->hasFile('productImage')
                ? (function () use ($request) {
                    $image = $request->file('productImage');
                    $imageName = time() . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('images/products'), $imageName);
                    return 'images/products/' . $imageName;
                })()
                : $product->image_path,
        ]);
        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Delete the image file if it exists
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }

        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
