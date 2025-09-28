<?php

namespace App\Models;

use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'name_ar',
        'name_en',
        'desc_ar',
        'desc_en',
        'price',
        'quantity',
        'image',
        'category_id'
    ];
    protected $appends = [
        'image_path',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function carts()
    {
        return $this->belongsToMany(Cart::class, 'product_cart')->withPivot('quantity', 'subTotal')->withTimestamps();
    }


    public function getNameAttribute() {
        return $this['name_'.app()->getLocale()];
    }
    public function getDescAttribute() {
        return $this['desc_'.app()->getLocale()];
    }
    public function getImagePathAttribute()
    {
        return asset('storage/'. $this->image);
    }

    // protected static function booted()
    // {
    //     static::updated(function ($product) {
    //         if ($product->quantity <= 5) {
    //             Notification::make()
    //                 ->title('⚠️ المنتج على وشك النفاد')
    //                 ->body("المنتج {$product->name_ar} متبقي منه {$product->quantity} فقط")
    //                 ->warning()
    //                 ->sendToDatabase(auth()->user());
    //         }
    //     });
    // }
}
