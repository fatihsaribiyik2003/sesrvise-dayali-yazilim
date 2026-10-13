<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Category extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;
    protected $fillable = ['name', 'slug','parent_id','is_active'];
    protected $casts = ['is_active'=>'boolean'];
}
