<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AutomobileImage extends Model
{
    use HasFactory;

    protected $table = 'automobile_images';

    protected $fillable = [
        'a_id',
        'image',
    ];

    public function automobile()
    {
        return $this->belongsTo(Automobiles::class, 'a_id');
    }
}
