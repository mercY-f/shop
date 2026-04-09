<?php

namespace Webprog\Shop\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Webprog\Shop\Database\Factories\OrderFactory;

class Order extends Model
{
    use HasFactory;

    protected $table = 'shop_orders';

    protected $fillable = [
        'customer_id', 'warehouse_id', 'status',
        'total_amount', 'delivery_cost', 'currency',
        'from_lat', 'from_lng', 'to_lat', 'to_lng', 'notes',
    ];

    protected $casts = [
        'total_amount'  => 'decimal:2',
        'delivery_cost' => 'decimal:2',
        'from_lat'      => 'decimal:8',
        'from_lng'      => 'decimal:8',
        'to_lat'        => 'decimal:8',
        'to_lng'        => 'decimal:8',
    ];

    protected static function newFactory(): OrderFactory
    {
        return OrderFactory::new();
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
