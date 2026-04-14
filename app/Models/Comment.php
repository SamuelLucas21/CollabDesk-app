<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_users',
        'id_tasks',
        'description_comment',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_users');
    }

    public function task()
    {
        return $this->belongsTo(Task::class, 'id_tasks');
    }
}
