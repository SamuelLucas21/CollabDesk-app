<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProjectPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return true;
    }
    public function create(User $user)
    {
        return true;
    }

    public function view(User $user, Project $project)
    {
        return $project->isMember($user);
    }

    public function update(User $user, Project $project)
    {
        return $project->canEditProject($user);
    }

    public function delete(User $user, Project $project)
    {
        return $user->id === $project->id_owner;
    }
    public function manageMembers(User $user, Project $project): bool
    {
        return $project->memberRole($user) === 'owner';
    }
}
