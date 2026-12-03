<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Automobiles extends Model
{
    use HasFactory;

    protected $attributes = [
        'type' => 0,
        'brand' => 0,
        'modal' => 0,
    ];

    protected $fillable = [       
        'location_disp_flag'    
    ];
    public function user()
    {
        return $this->belongsTo(User::class , 'user_id')->withDefault([
            'name' => 'Automobile Seller',
            'phone' => '',
            'email' => '',
        ]);
    }

    public function Automobile_images()
    {
        return $this->hasMany(AutomobileImage::class, 'a_id');
    }

    public function images()
    {
        return $this->Automobile_images();
    }

    public function primaryImage()
    {
        return $this->hasOne(AutomobileImage::class, 'a_id')->oldestOfMany();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1)->orWhere('status', 'active');
    }

    public function scopeWithOptimizedRelations($query)
    {
        return $query->with(['user', 'Automobile_images']);
    }
}
