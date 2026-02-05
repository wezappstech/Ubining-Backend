<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SramabikashCategory extends Model
{
    use HasFactory;
    
            protected $fillable = [
        'category_name_ban',
        'category_name_eng',
        'category_slug',
        'sequence',
        'status',
    ];


    public function articles()
    {

        return $this->hasMany(Sramabikash::class, 'cat_id', 'id');
    }

    public function scopeActive($query)
    {

        return $query->where('status', 2);
    }
}
