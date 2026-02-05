<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeatureArticle extends Model
{
    use HasFactory;
    
    protected $table="feature_articles";
    
    protected $fillable = ['module_name', 'article_id'];
}
