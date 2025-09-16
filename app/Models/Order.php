<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'order_number',
        'phone_number',
        'total_amount',
        'status',
        'shipping_address',
        'payment_method',
    ];
    public function user() :BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function product() :BelongsToMany
    {
        return $this->belongsToMany(Product::class)->withPivot('quantity');
    }
}
