<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MainCategory extends Model
{
    use HasFactory;

    protected $table = 'main_category';

    protected $fillable = [
        'main_name',
    ];

    public $timestamps = false;

    public function properties()
    {
        return $this->hasMany(Property::class, 'main_cat');
    }
}

