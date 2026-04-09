<?php

namespace Webprog\Shop\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Webprog\Shop\Database\Factories\CustomerFactory;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'shop_customers';

    protected $fillable = ['name', 'email', 'phone', 'address', 'city', 'country'];

    protected static function newFactory(): CustomerFactory
    {
        return CustomerFactory::new();
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
