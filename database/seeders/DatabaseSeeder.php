<?php

namespace Database\Seeders;

use App\Models\Paper;
use App\Models\ProgressLog;
use App\Models\ResearchItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $supervisors = collect(range(1, 2))->map(fn ($i) => User::create([
            'name' => "Supervisor {$i}", 'email' => "supervisor{$i}@example.test",
            'password' => Hash::make('Password123!'), 'role' => 'supervisor',
        ]));

        $researchers = collect();
        foreach ($supervisors as $index => $supervisor) {
            foreach (range(1, $index === 0 ? 3 : 2) as $n) {
                $researchers->push(User::create([
                    'name' => "Researcher {$n}-".($index + 1),
                    'email' => "researcher{$index}{$n}@example.test",
                    'password' => Hash::make('Password123!'),
                    'role' => 'researcher', 'supervisor_id' => $supervisor->id,
                ]));
            }
        }

        $statuses = ['planned', 'in_progress', 'blocked', 'done'];
        foreach ($researchers as $index => $researcher) {
            foreach (range(1, 6) as $n) {
                $status = $statuses[($n + $index) % 4];
                ResearchItem::create([
                    'researcher_id' => $researcher->id,
                    'created_by' => $researcher->id,
                    'title' => "Research task {$n} for {$researcher->name}",
                    'description' => fake()->paragraph(),
                    'type' => ['reading','experiment','writing'][$n % 3],
                    'status' => $status,
                    'priority' => ['low','medium','high'][$n % 3],
                    'due_date' => today()->addDays($n * 5),
                    'blocked_reason' => $status === 'blocked' ? 'Waiting for required research resources.' : null,
                ]);
            }
        }

        foreach (range(1, 20) as $i) {
            $owner = $researchers->random();
            Paper::create([
                'title' => fake()->sentence(), 'authors' => fake()->name(),
                'year' => fake()->numberBetween(2015, (int) date('Y')),
                'venue' => fake()->company().' Journal', 'doi' => null,
                'url' => fake()->url(), 'reading_status' => ['to_read','reading','read'][$i % 3],
                'added_by' => $owner->id,
            ]);
        }

        $items = ResearchItem::all();
        foreach (range(1, 60) as $i) {
            $item = $items->random();
            ProgressLog::create([
                'research_item_id' => $item->id, 'user_id' => $item->researcher_id,
                'log_date' => today()->subDays(rand(0, 30)),
                'hours' => fake()->randomFloat(2, 0.5, 5),
                'note' => fake()->sentence(),
            ]);
        }
    }
}
