<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'image', 'price', 'sale_price', 'category_id', 'description', 'quantity', 'status'];
    //1-1
    public function cat() {
        return $this->hasOne(Category::class, 'id', 'category_id');
    }
    //1-n
    public function images() {
        return $this->hasMany(product_images::class, 'product_id', 'id');
    }
}
