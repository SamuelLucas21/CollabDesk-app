<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Project;
use App\Models\User;
use App\Models\Task;
use App\Models\Comment;
use App\Models\Tag;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Samuel Chaves',
            'email' => 'samuel@gmail.com',
        ]);

        User::factory()->count(8)->create();

        $allUsers = User::all();

        foreach (range(1, 5) as $i) {
            $owner = $allUsers->random();

            $project = Project::create([
                'project_title' => fake()->sentence(3),
                'description' => fake()->paragraph(),
                'id_owner' => $owner->id,
            ]);

            $project->members()->attach($owner->id, [
                'role' => 'owner',
                'function' => 'Owner',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $availableUsers = $allUsers
                ->where('id', '!=', $owner->id)
                    ->shuffle();

            $extraMembersCount = min(
                $availableUsers->count(),
                rand(1, min(5, $availableUsers->count()))
            );

            $selectedMembers = $availableUsers->take($extraMembersCount);

            foreach ($selectedMembers as $member) {
                $project->members()->attach($member->id, [
                    'role' => fake()
                                ->randomElement(['member',
                                                 'member',
                                                 'guest']),
                    'function' => fake()
                                ->randomElement([
                                                'Developer',
                                                'Manager',
                                                'Tester']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $projectMembers = $project->members()->get();
            $membersOnly = $projectMembers->filter(function ($user) {

            return in_array($user->pivot->role, [
                    'owner', 'member']);
            });

            $tagNames = [
                'API',
                'Banco de Dados',
                'Frontend',
                'Backend',
                'Bug',
                'Deploy',
                'Teste',
                'UI/UX',
                'Segurança',
                'Performance',
                'Integração',
                'Refatoração',
            ];

            $selectedTagNames = fake()->randomElements($tagNames, rand(4, 8), false);
            $projectTags = [];

            foreach ($selectedTagNames as $tagName) {
                $tag = Tag::create([
                    'name' => $tagName,
                    'project_id' => $project->id,
                ]);

                $projectTags[] = $tag->id;
            }

            foreach (range(1, rand(3, 7)) as $j) {
                $creatorPool = $membersOnly->isNotEmpty() ? $membersOnly : $projectMembers;
                $creator = $creatorPool->random();
                $assignee = $creatorPool->random();

                $task = Task::create([
                    'task_title' => fake()->sentence(4),
                    'description' => fake()->paragraph(),
                    'status' => fake()
                                    ->randomElement(['New',
                                                     'In Progress',
                                                     'Completed']),
                    'deadline' => now()->addDays(rand(3, 30))
                                            ->format('Y-m-d'),
                    'created_by' => $creator->id,
                    'project_id' => $project->id,
                    'assigned_to' => $assignee->id,
                ]);

                if (!empty($projectTags) && fake()->boolean(70)) {
                    $numTaskTags = rand(1, min(3, count($projectTags)));
                    $taskTags = fake()->randomElements($projectTags, $numTaskTags, false);
                    $task->tags()->sync(array_unique($taskTags));
                }

                foreach (range(1, rand(1, 3)) as $k) {
                    Comment::create([
                        'id_users' => $projectMembers->random()->id,
                        'id_tasks' => $task->id,
                        'description_comment' => fake()->sentence(8),
                    ]);
                }
            }
        }
    }
}
