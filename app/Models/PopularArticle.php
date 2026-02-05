<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PopularArticle extends Model
{
    use HasFactory;
    
    protected $table="popular_articles";
    
    protected $fillable = ['module_name', 'article_id'];
}
