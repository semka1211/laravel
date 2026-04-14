<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes; ← Закомментировано

class Post extends Model
{
    // use SoftDeletes; ← Закомментировано
    
    protected $table = 'posts';
    
    protected $fillable = ['title', 'desc', 'text', 'date'];
    
    protected $casts = [
        'date' => 'datetime',
    ];
}
