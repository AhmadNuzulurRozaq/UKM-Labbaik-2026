<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Articles extends Model
{
    protected $table = 'articles';
    protected $fillable = [
        'article_code',
        'user_id',
        'category_id',
        'title',
        'slug',
        'content',
        'image',
        'status',
        'view_count',
    ];
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    public function category(){
        return $this->belongsTo(Categories::class, 'category_id');
    }
}