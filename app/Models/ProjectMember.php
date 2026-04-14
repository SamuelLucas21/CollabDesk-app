<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ProjectMember extends Pivot
{
    protected $table = 'members_list';

    protected $fillable = [
        'id_project',
        'id_member',
        'role',
        'function',
    ];
}