<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    protected $table = 'categories';
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    public function article(){
        return $this->hasMany(Articles::class, 'category_id');
    }
}
