<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'seller_profile_id',
    'category_id',
    'title',
    'slug',
    'description',
    'price',
    'status',
    'listing_type',
    'area',
    'area_unit',
    'bedrooms',
    'bathrooms',
    'parking',
    'address',
    'city',
    'locality',
    'state',
    'google_maps_link',
    'is_featured',
    'features',
    'views_count',
    'payment_screenshot',
    'admin_remarks'
])]
class Property extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'area' => 'decimal:2',
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
            'parking' => 'integer',
            'is_featured' => 'boolean',
            'features' => 'array',
            'views_count' => 'integer',
        ];
    }

    public function sellerProfile()
    {
        return $this->belongsTo(SellerProfile::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order', 'asc');
    }

    public function mainImage()
    {
        return $this->hasOne(PropertyImage::class)->where('is_main', true);
    }

    public function enquiries()
    {
        return $this->hasMany(Enquiry::class);
    }

    // Helper to get formatted price
    public function getFormattedPriceAttribute()
    {
        if ($this->price >= 10000000) {
            return '₹' . round($this->price / 10000000, 2) . ' Cr';
        } elseif ($this->price >= 100000) {
            return '₹' . round($this->price / 100000, 2) . ' Lakh';
        }
        return '₹' . number_format($this->price, 0);
    }
}
