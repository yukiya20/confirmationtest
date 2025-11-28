<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'first_name',
        'last_name',
        'gender',
        'email',
        'tel',
        'address',
        'building',
        'detail',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getGenderTextAttribute()
    {
        if ($this->gender == 1) {
            return '男性';
        } elseif ($this->gender == 2) {
            return '女性';
        } else {
            return 'その他';
        }
    }


    // 氏名まとめ表示
    public function getFullNameAttribute()
    {
        return "{$this->last_name} {$this->first_name}";
    }
}
