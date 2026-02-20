<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    use HasFactory;
    protected $fillable = [
        'order_id',
        'user_id',
        'total_price',
        'status',
    ];
    public function tickets() {
    return $this->hasMany(Tikets::class);
}
public function payment() {
    return $this->hasOne(Payments::class);
}
}
