<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Project extends Model
{
    protected $table = 'projects';

    protected $fillable = [
        'project_title',
        'description',
        'id_owner',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_owner');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'members_list',
            'id_project',
            'id_member'
        )
        ->using(ProjectMember::class)
        ->withPivot(['role', 'function'])
        ->withTimestamps();
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'project_id');
    }

    public function tags(): HasMany
    {
        return $this->hasMany(Tag::class, 'project_id');
    }

    public function isMember(User $user): bool
    {
        if ((int) $this->id_owner === (int) $user->id) {
            return true;
        }

        return $this->members()
            ->where('users.id', $user->id)
            ->exists();
    }

    public function memberRole(User $user): ?string
    {
        if ((int) $this->id_owner === (int) $user->id) {
            return 'owner';
        }

        $member = $this->members()
            ->where('users.id', $user->id)
            ->first();

        return $member?->pivot?->role;
    }

    public function canManageMembers(User $user): bool
    {
        return $this->memberRole($user) === 'owner';
    }

    public function canEditProject(User $user): bool
    {
        return in_array($this->memberRole($user),
                                     ['owner',
                                      'member'],
                                       true);
    }

    public function canCreateTasks(User $user): bool
    {
        return in_array($this->memberRole($user), ['owner',
                                                   'member',
                                                   'guest'],
                                                    true);
    }

    public function canAssignTasks(User $user): bool
    {
        return in_array($this->memberRole($user),
                                                ['owner',
                                                 'member'],
                                                  true);
    }
}
