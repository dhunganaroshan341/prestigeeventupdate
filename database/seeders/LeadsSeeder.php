<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Leads;
use App\Models\Children;
use App\Models\ChildSpouse;

class LeadsSeeder extends Seeder
{
    public function run(): void
    {
        // Create 5 leads with children and spouses
        Leads::factory()
            ->count(5)
            ->create()
            ->each(function ($lead) {
                // Create 1-3 children per lead
                $children = Children::factory()
                    ->count(rand(1, 3))
                    ->for($lead)
                    ->create();

                // For each married child, create spouse
                foreach ($children as $child) {
                    if ($child->married) {
                        ChildSpouse::factory()->for($child)->create();
                    }
                }
            });
    }
}
