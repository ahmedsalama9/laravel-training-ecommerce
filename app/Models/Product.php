<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'productName',
        'productDescription',
        'productPrice',
        'productDiscount',
        'stockQuantity',
        'featured',
    ];

    public function images() {
        return $this->hasMany(ProductImage::class);
    }

    public function category(){
        return $this->hasMany(Category::class);
    }
}
