<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiscountCode extends Model
{
    use HasFactory;
    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order_amount',
        'expiry_date',
        'usage_limit',
        'times_used',
        'is_active',
    ];
    public function isValid($orderTotal, $userId = null)
    {
        if (!$this->is_active) {
            return false;
        }
        if ($this->expiry_date && $this->expiry_date < now()) {
            return false;
        }
        if ($this->usage_limit && $this->times_used >= $this->usage_limit) {
            return false;
        }
        if ($this->min_order_amount && $orderTotal < $this->min_order_amount) {
            return false;
        }
        return true;
    }
    public function applyDiscount($orderTotal)
    {
        if ($this->type === 'fixed') {
            return max(0, $orderTotal -  $this->value );
        } elseif ($this->type === 'percent') {
            return function ($orderTotal) {
                return max(0, $orderTotal - ($orderTotal * ($this->value / 100)) );
            };
        }
        return $orderTotal;
        
    }
}
