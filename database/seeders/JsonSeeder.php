<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class JsonSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(env('APP_TEMP').'ex2627.json'), true, flags: JSON_THROW_ON_ERROR);

        foreach ($data['usuaris']['usuari'] as $item) {
            $user = User::create(collect($item)->except('incidents')->all());

            foreach ($item['incidents'] as $incident) {
                $category = Category::firstOrCreate(['name' => $incident['category']]);
                $user->categories()->attach($category, [
                    'description' => $incident['description'],
                    'priority' => $incident['priority'],
                ]);
            }
        }
    }
}
