<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CommentPolicy
{
    use HandlesAuthorization;

    public function before(User $user, string $ability): bool|null
    {
        return true;
    }

    public function viewAny(User $user, Task $task): bool
    {
        return true;
    }

    public function create(User $user, Task $task): bool
    {
        return true;
    }

    public function view(User $user,
                         Comment $comment,
                         Task $task): bool
    {
        return true;
    }

    public function update(User $user,
                           Comment $comment,
                           Task $task): bool
    {
        return true;
    }

    public function delete(User $user,
                           Comment $comment,
                           Task $task): bool
    {
        return true;
    }
}
