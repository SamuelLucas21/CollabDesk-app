<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function view(User $user, Task $task): bool
    {
        return $task->project
                        ->members()
                            ->where('users.id', $user->id)
                                ->exists();
    }

    public function create(User $user, $project): bool
    {
        $member = $project
                    ->members()
                        ->where('users.id', $user->id)
                            ->first();

        return $member
                 &&
                in_array($member->pivot->role, ['owner',
                                                'member',
                                                'guest']);
    }

    public function update(User $user, Task $task): bool
    {
        $member = $task->project
                            ->members()
                                ->where('users.id', $user->id)
                                    ->first();

        return $member
                &&
                in_array($member->pivot->role, ['owner',
                                                'member']);
    }

    public function assign(User $user, Task $task): bool
    {
        $member = $task->project
                            ->members()
                                ->where('users.id', $user->id)
                                    ->first();

        return $member
                &&
                in_array($member->pivot->role, ['owner',
                                                'member']);
    }
}
