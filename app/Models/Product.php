<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;
     protected $primaryKey = 'product_id'; // đặt đúng tên cột PK
    public $incrementing = true;          // nếu auto-increment
    protected $keyType = 'int';           // nếu số nguyên
    protected $fillable = [
        'product_name',
        'product_description',
        'image',
        'category_id',
        'product_quantity',
    ];

    // Các cột bị ẩn khi serialize
    protected $hidden = [
        // ví dụ: nếu muốn ẩn thông tin nhạy cảm
    ];

    // Soft delete column
    protected $dates = ['deleted_at'];
   public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id', 'category_id');
    }

    
}
