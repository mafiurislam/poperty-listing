<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'user_id',
    'business_name',
    'bio',
    'profile_photo',
    'aadhar_number',
    'pan_number',
    'kyc_document',
    'kyc_document_type',
    'kyc_status',
    'membership_screenshot',
    'membership_status',
    'membership_approved_at',
    'rejection_reason',
    'whatsapp_number',
    'website',
    'total_listings',
    'total_views'
])]
class SellerProfile extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'membership_approved_at' => 'date',
            'total_listings' => 'integer',
            'total_views' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function properties()
    {
        return $this->hasMany(Property::class);
    }

    public function isVerified()
    {
        return $this->kyc_status === 'approved';
    }

    public function isPremium()
    {
        return $this->membership_status === 'approved';
    }
}
