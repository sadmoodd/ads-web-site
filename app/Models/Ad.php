<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use PHPUnit\Framework\TestRunner;


class Ad extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'city_id', 'title', 'description',
        'price', 'condition', 'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2', 
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function city(){
        return $this->belongsTo(City::class);
    }

    public function images(){
        return $this->hasMany(Image::class);
    }

    public function mainImage(){
        return $this->hasOne(Image::class)->where('is_main', true);
    }
}
