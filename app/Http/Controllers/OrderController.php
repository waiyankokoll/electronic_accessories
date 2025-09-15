<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DiscountCode;
use Carbon\Carbon;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $orderTotal = $this->calculateOrderTotal();
        $discountCode = null;

        if (session()->has('discount_code')) {
            $discountCode = DiscountCode::where('code', session('discount_code'))->first();
            if ($discountCode) {
                // Amount တွက်
                $discountAmount = $discountCode->type === 'percent'
                    ? ($orderTotal * $discountCode->value / 100)
                    : $discountCode->value;

                $orderTotal -= $discountAmount;

                $discountCode->increment('times_used');
            }
        }

        $order = new Order();
        $order->user_id = Auth()->user()->id;
        $order->order_number = 'ORD-' . strtoupper(uniqid());
        $order->phone_number = $request->phone;
        $order->shipping_address = $request->address;
        $order->payment_method = $request->payment;
        $order->status = 'pending';
        $total = 0;
        $itemArray = json_decode($request->itemstring);
        foreach ($itemArray as $item) {
            $total += $item->price * $item->qty;
        }
        $order->total_amount = $total;
        $order->save();
        foreach ($itemArray as $item) {
            $order->product()->attach($item->id,['quantity'=> $item->qty]);
        }
        return response()->json([
            'order'=>$order
        ]);
        if ($product) {
            if ($product->stock >= $item['quantity']) {
                $product->decrement('stock', $item['quantity']);
            } else {
                return response()->json([
                    'status' => 'failed',
                    'message' => $product->name . ' stock is not enough.'
                ]);
            }
        } else {
            return response()->json([
                'status' => 'failed',
                'message' => 'Product not found.'
            ]);
    }
    }


    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }

    public function checkout(Request $request)
{
    $discountCode = null;

    if ($request->has('code')) {
        $discountCode = DiscountCode::where('code', $request->code)->first();

        // ❗ Expiry Check
        if (!$discountCode || 
            ($discountCode->expires_at && Carbon::now()->greaterThan($discountCode->expires_at))
        ) {
            $discountCode = null; // Expired => null သတ်မှတ်
        }
    }

    return view('checkout', compact('discountCode'));
}
public function applyDiscount(Request $request)
{
    $request->validate([
        'code' => 'required|string'
    ]);

    $code = DiscountCode::where('code', $request->code)->first();

    if (!$code) {
        // ❌ မရှိဘူး
        return back()->with('error', 'Invalid discount code.');
    }

    // ❌ အချိန်လွန်
    if ($code->expires_at && Carbon::now()->greaterThan($code->expires_at)) {
        return back()->with('error', 'This discount code has expired.');
    }

    // ❌ Usage Limit ရောက်ပြီ
    if ($code->usage_limit !== null && $code->times_used >= $code->usage_limit) {
        return back()->with('error', 'This discount code has reached its usage limit.');
    }

    // ✅ Pass
    session(['discount_code' => $code->code]); // Checkout ရှေ့ဆက်ချိန်မှာ သုံးနိုင်ဖို့ Session ထဲသိုလှောင်
    return back()->with('success', 'Discount code applied successfully!');
}
}
