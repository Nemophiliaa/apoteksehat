<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'prescription_id',
        'payment_method',
        'status',
        'subtotal',
        'shipping_cost',
        'total',
        'recipient_name',
        'recipient_phone',
        'postal_code',
        'full_address',
        'payment_reference', 
        'admin_notes'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function prescription()
    {
        return $this->belongsTo(Prescription::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

}
