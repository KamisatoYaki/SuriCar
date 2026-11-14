<?php

namespace Database\Seeders;

use App\Models\Analysis;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::factory(10)->create();

        Analysis::factory(100)
            ->recycle($users)
            ->create();
    }
}
