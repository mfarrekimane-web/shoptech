<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
        'stock',
    ];

    // Un produit appartient à une catégorie
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function orderItems() {
    return $this->hasMany(OrderItem::class);
}
public function reviews()
{
    return $this->hasMany(Review::class);
}
public function complaints()
{
    return $this->hasMany(Complaint::class);
}
}