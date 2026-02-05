<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventManage extends Model
{
    use HasFactory;
    
    protected $table = 'events';
    
    protected $fillable = [
    'title_eng',
    'title_ban',
    'slug',
    'short_eng',
    'short_ban',
    'body_eng',
    'body_ban',
    'tag_eng',
    'date_eng',
    'tag_ban',
    'author_eng',
    'author_ban',
    'status',
];

    
    public function scopeActive($query){
        
        return $query->where('status',2);
    }
    
    // public function category(){
        
    //     return $this->belongsTo(CategoryManage::class,'cat_id','id');
    // }
}
