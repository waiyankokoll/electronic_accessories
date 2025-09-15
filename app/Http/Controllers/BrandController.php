<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $brands = Brand::all();
        return view('backend.ui.brand.list', compact('brands'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.ui.brand.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'brandName' => 'required|string|max:255|unique:brands,name',
            'brandImage' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $brand = new Brand();
        $brand->name = $request->brandName;
        if ($request->hasFile('brandImage')) {
            $image = $request->file('brandImage');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $uploadPath = public_path('images/brands');
            $image->move($uploadPath, $imageName);
            $brand->image = 'images/brands/' . $imageName;
        }
        $brand->save();

        return redirect()->route('brands.index')->with('success', 'Brand created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Brand $brand)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Brand $brand)
    {
        return view('backend.ui.brand.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'brandName' => 'required|string|max:255',
            'brandImage' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if ($request->hasFile('brandImage')) {
            // Delete the old image if it exists
            if ($brand->image && file_exists(public_path($brand->image))) {
                unlink(public_path($brand->image));
            }
        }
        $brand->update([
            'name' => $request->brandName,
            'image' => $request->hasFile('brandImage')
                ? (function () use ($request) {
                    $image = $request->file('brandImage');
                    $imageName = time() . '.' . $image->getClientOriginalExtension();
                    $uploadPath = public_path('images/brands');
                    $image->move($uploadPath, $imageName);
                    return 'images/brands/' . $imageName;
                })() : $brand->image,
        ]);

        return redirect()->route('brands.index')->with('success', 'Brand updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand)
    {
        $brand->delete();
        return redirect()->route('brands.index')->with('success', 'Brand deleted successfully.');
    }
}
