<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_title',
        'description',
        'status',
        'deadline',
        'created_by',
        'assigned_to',
        'project_id',
    ];

    protected $casts = [
        'deadline' => 'date',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'id_tasks');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'task_tag',
                                                'task_id',
                                                'tag_id');
    }

    public function isAssignedTo(User $user): bool
    {
        return (int) $this->assigned_to === (int) $user->id;
    }

    public function canBeEditedBy(User $user): bool
    {
        return $this->project?->canEditProject($user)
                                ??
                                false;
    }

    public function canBeAssignedBy(User $user): bool
    {
        return $this->project?->canAssignTasks($user)
                                ??
                                false;
    }
}
