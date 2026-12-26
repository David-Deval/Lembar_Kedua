<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'user_id', 
        'category_id', 
        'title', 
        'author', 
        'condition',
        'book_language', 
        'price', 
        'stock', 
        'image', 
        'description'
    ];

    public function seller(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function orders(){
        return $this->hasMany(Order::class);
    }
}
