<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    use HasFactory;
    protected $table = 'groups';
    protected $fillable = ['name']; // tuỳ theo cột của bảng groups
    public function Users():HasMany
    {
        return $this->hasMany(User::class);
    }
}
