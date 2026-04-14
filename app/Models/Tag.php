<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = [
        'name',
        'project_id',
    ];

    public function tasks()
    {
        return $this->belongsToMany(Task::class,
                                    'task_tag',
                                    'tag_id',
                                    'task_id');
    }
}
