<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryFilm extends Model
{
    public $timestamps = false;

    protected $fillable = ['category_id', 'film_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function film()
    {
        return $this->belongsTo(Film::class);
    }
}