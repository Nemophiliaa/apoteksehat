<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id','name','description', 'storage_instruction', 'price','stock','requires_prescription','image']; 

    public function category() {
        return $this->belongsTo(Category::class); 
    } 

    public function cart(){
        return $this->hasMany(Cart::class);
    }

    public function items(){
        return $this->hasMany(OrderItem::class);
    }
} 

?>
