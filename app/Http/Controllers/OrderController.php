<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DiscountCode;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('backend.ui.order.list', [
            'orders' => Order::with('user')->orderBy('id', 'desc')->get()
        ]);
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
        $orderTotal = $this->calculateOrderTotal($request);
        $discountCode = null;

        if (session()->has('discount_code')) {
            $discountCode = DiscountCode::where('code', session('discount_code'))->first();
            if ($discountCode) {
                $discountAmount = $discountCode->type === 'percent'
                    ? ($orderTotal * $discountCode->value / 100)
                    : $discountCode->value;

                $orderTotal -= $discountAmount;
                $discountCode->increment('times_used');
            }
        }

        $order = DB::transaction(function () use ($request, $orderTotal) {

            $order = new Order();
            $order->user_id = auth()->user()->id;
            $order->order_number = uniqid();
            $order->phone_number = $request->phone;
            $order->shipping_address = $request->address;
            $order->payment_method = $request->payment;
            $order->status = 'pending';
            $order->total_amount = $orderTotal;
            $order->save();

            $itemArray = json_decode($request->itemstring);

            foreach ($itemArray as $item) {
                $product = Product::lockForUpdate()->find($item->id);

                if (!$product || $product->stock < $item->qty) {
                    throw new \Exception("Not enough stock for {$item->name}");
                }

                $product->decrement('stock', $item->qty);

                $order->product()->attach($item->id, [
                    'quantity' => $item->qty
                ]);
            }

            return $order;
        });

        return response()->json([
            'order' => $order
        ]);
    }

    protected function calculateOrderTotal(Request $request)
    {
        $total = 0;
        $itemArray = json_decode($request->itemstring);

        foreach ($itemArray as $item) {
            $total += $item->price * $item->qty; 
        }

        return $total;
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        return view('backend.ui.order.deail', compact('order'));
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

        if (!$discountCode || 
            ($discountCode->expires_at && Carbon::now()->greaterThan($discountCode->expires_at))
        ) {
            $discountCode = null; 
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
        return back()->with('error', 'Invalid discount code.');
    }

    if ($code->expires_at && Carbon::now()->greaterThan($code->expires_at)) {
        return back()->with('error', 'This discount code has expired.');
    }

    if ($code->usage_limit !== null && $code->times_used >= $code->usage_limit) {
        return back()->with('error', 'This discount code has reached its usage limit.');
    }

    session(['discount_code' => $code->code]);
    return back()->with('success', 'Discount code applied successfully!');
}
}
