<?php

namespace App\Http\Controllers;

use App\Models\DiscountCode;
use Illuminate\Http\Request;

class DiscountCodeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $discountCodes = DiscountCode::all();
        return view('backend.ui.discountcode.list', compact('discountCodes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.ui.discountcode.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'discountCode' => 'required|unique:discount_codes,code',
        'type' => 'required|in:fixed,percent',
        'value' => 'required|numeric|min:1',
        'expiry_date' => 'nullable|date',
        'min_order_amount' => 'nullable|numeric|min:0',
    ]);

    DiscountCode::create([
        'code' => $request->discountCode,
        'type' => $request->type,
        'value' => $request->value,
        'min_order_amount' => $request->min_order_amount,
        'expiry_date' => $request->expiry_date, // map to correct DB column
        'usage_limit' => $request->usage_limit,
    ]);

    return redirect()->route('discount_codes.index')->with('success', 'Discount code created successfully!');
}

    /**
     * Display the specified resource.
     */
    public function show(DiscountCode $discountCode)
    {
        return view('discount_codes.show', compact('discountCode'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DiscountCode $discountCode)
    {

        return view('backend.ui.discountcode.edit', compact('discountCode'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DiscountCode $discountCode)
    {
        $request->validate([
        'discountCode' => 'required|unique:discount_codes,code,' . $discountCode->id,
        'type' => 'required|in:fixed,percent',
        'value' => 'required|numeric|min:1',
        'expiry_date' => 'nullable|date',
        'min_order_amount' => 'nullable|numeric|min:0',
        ]);
        $discountCode->update([
            'code' => $request->discountCode,
            'type' => $request->type,
            'value' => $request->value,
            'min_order_amount' => $request->min_order_amount,
            'expiry_date' => $request->expiry_date, // map to correct DB column
            'usage_limit' => $request->usage_limit,

        ]);
        return redirect()->route('discount_codes.index')->with('success', 'Discount code Edit successfully!');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DiscountCode $discountCode)
    {
        $discountCode->delete();
        return redirect()->route('discount_codes.index')->with('success', 'Discount code deleted successfully!');
    }
}
