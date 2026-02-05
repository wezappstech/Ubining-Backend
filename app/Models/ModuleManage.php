<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModuleManage extends Model
{
    use HasFactory;
    
    protected $table = 'module_manages';
 
        protected $fillable = [
        'module_name_ban',
        'module_name_eng',
        'module_url',
        'sequence',
        'status',
    ];


    public function scopeActive($query){
        
        return $query->where('status',2);
    }
}
