<?php

namespace Webprog\Shop\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Webprog\Shop\Database\Factories\WarehouseFactory;

class Warehouse extends Model
{
    use HasFactory;

    protected $table = 'shop_warehouses';

    protected $fillable = ['name', 'address', 'city', 'country', 'latitude', 'longitude'];

    protected $casts = [
        'latitude'  => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    protected static function newFactory(): WarehouseFactory
    {
        return WarehouseFactory::new();
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
