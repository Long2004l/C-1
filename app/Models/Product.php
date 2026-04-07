<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Cho phép insert dữ liệu (fix lỗi mass assignment)
    protected $fillable = [
        'name',
        'price',
        'quantity',
        'category_id',
        'image'
    ];

    // Quan hệ: Product thuộc về Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}