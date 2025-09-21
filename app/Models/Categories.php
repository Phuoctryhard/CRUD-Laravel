<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Categories extends Model
{
    use HasFactory;
    use SoftDeletes;
   // protected $table = 'categories'; // mặc định Laravel tự hiểu, nhưng khai báo nếu muốn rõ ràng

  //  protected $primaryKey = 'category_id'; // nếu PK không phải 'id'

    protected $fillable =[
        'name'
    ];
   // Quan hệ 1-n với Product
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'category_id');
    }
}
