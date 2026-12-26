<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 
        'book_id', 
        'quantity', 
        'total_price', 
        'shipping_address', 
        'status'
    ];

    public function buyer(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function book(){
        return $this->belongsTo(Book::class);
    }
}
