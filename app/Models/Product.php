<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Product extends Model
{
    protected $collection = "products";
    protected $fillable = ["name","qty","price","status","category_id","image","image_url","image_public_id"];
    //protected $appends = ['image_url'];
    protected $casts = [
        'status' => 'boolean'
    ];
    // public function getImageUrlAttribute(): ?string
    // {
    //     return $this->image ? asset('storage/' . $this->image) : null;
    // }
    public function category(){
        return $this->belongsTo(Category::class,"category_id","_id");
    }
}
