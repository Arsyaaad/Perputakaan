<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable =[
        'category_id',
        'name',
        'image',
        'publisher',
        'publication_year',
        'author',
        'isbn',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}

 