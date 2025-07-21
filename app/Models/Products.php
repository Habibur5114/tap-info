<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'product_cat_id');
    }

    public function colors()
    {
        return $this->hasMany(ProductColors::class, 'product_id')->orderBy('order_id','asc');
    }

    public function colorsActive()
    {
        return $this->hasMany(ProductColors::class, 'product_id')->where('product_colors.status',1)->orderBy('product_colors.order_id','asc');
    }
    
    

}
