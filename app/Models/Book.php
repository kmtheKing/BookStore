<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    // Allow mass assignment for common book fields
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'author',
        'description',
        'price',
        'stock_quantity',
        'cover_image',
        'is_active',
    ];
    public function seller()
{
    return $this->belongsTo(User::class, 'user_id');
}

public function category()
{
    return $this->belongsTo(Category::class);
}
}
