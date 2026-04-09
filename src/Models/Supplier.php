<?php

namespace Webprog\Shop\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Webprog\Shop\Database\Factories\SupplierFactory;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'shop_suppliers';

    protected $fillable = ['name', 'email', 'phone', 'address', 'city', 'country'];

    protected static function newFactory(): SupplierFactory
    {
        return SupplierFactory::new();
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
