<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'aspiration_id',
        'content',
        'is_official',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function aspiration()
    {
        return $this->belongsTo(Aspiration::class);
    }
}
