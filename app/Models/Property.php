<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $table = 'properties';
    protected $primaryKey = 'id';

    protected $casts = [
        'bed_type' => 'object',
        'rent'     => 'object',
        'en'       => 'object',
    ];

    public function getFacilitiesAttribute($value)
    {
        if (is_array($value)) {
            return $value;
        }
        if (is_string($value) && !empty($value)) {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
        if (is_object($value)) {
            return (array) $value;
        }
        return [];
    }

    public function testimonial()
    {
        return $this->hasOne(Testimonial::class, 'property_id');
    }

    public function User()
    {
        return $this->belongsTo(User::class, 'user_id')->withDefault([
            'name'  => 'Host',
            'email' => 'contact@homeireland.ie',
            'phone' => '',
            'image' => null,
        ]);
    }

    public function owner()
    {
        return $this->User();
    }

    public function category()
    {
        return $this->belongsTo(MainCategory::class, 'main_cat')->withDefault([
            'main_name' => 'General',
        ]);
    }

    public function property_images()
    {
        return $this->hasMany(PropertyImage::class, 'property_id');
    }

    public function images()
    {
        return $this->property_images();
    }

    public function primaryImage()
    {
        return $this->hasOne(PropertyImage::class, 'property_id')->oldestOfMany();
    }

    public function property_enquiries()
    {
        return $this->hasMany(PropertyEnquiry::class, 'property_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1)->orWhere('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->whereIn('subcription_type', [1, 3, 4, 5]);
    }

    public function scopeWithOptimizedRelations($query)
    {
        return $query->with(['User', 'property_images']);
    }
}
