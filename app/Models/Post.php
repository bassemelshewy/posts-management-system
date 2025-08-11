<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'contact_phone'
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($post) {
            if (strlen($post->description) > 2048) {
                throw new \InvalidArgumentException('Description cannot exceed 2KB');
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getShortDescriptionAttribute()
    {
        return substr($this->description, 0, 512);
    }
}
