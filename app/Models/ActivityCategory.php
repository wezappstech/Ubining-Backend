<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityCategory extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'category_name_ban',
        'category_name_eng',
        'category_slug',
        'sequence',
        'body_eng',
        'body_ban',
        'status',
    ];
    
        public function articles()
    {

        return $this->hasMany(Activity::class, 'cat_id', 'id');
    }

}
