<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matches extends Model
{
    use HasFactory;
    protected $fillable = [
         'match_id',
         'title',
         'match_date',
         'location',
         'total_seats',
    ];
    public function tickets() {
    return $this->hasMany(Tikets::class);
}
}


