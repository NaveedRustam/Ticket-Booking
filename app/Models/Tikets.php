<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use PhpParser\Node\Expr\Match_;

class Tikets extends Model
{
    use HasFactory;
    protected $fillable = [
        'tikets_id',
        'match_id',
        'user_id',
        'status',
        'price',
        'location',
        'date',
    ];
    public function match() {
    return $this->belongsTo(Matches::class);
}
public function user() {
    return $this->belongsTo(User::class);
}
public function order() {
    return $this->belongsTo(Orders::class);
}
}
