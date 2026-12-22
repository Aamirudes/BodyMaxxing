<?php

namespace Database\Seeders;

use App\Models\Exercise;
use Illuminate\Database\Seeder;

class ExerciseLibrarySeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = __DIR__.'/full_exercises.json';
        if (! is_file($jsonPath)) {
            $this->command?->error('full_exercises.json not found!');

            return;
        }

        $items = json_decode(file_get_contents($jsonPath), true) ?: [];
        $now = now();

        // Remove previous non-dataset default exercises so ONLY the full 1,324 dataset remains
        Exercise::query()
            ->whereNull('created_by_gym_id')
            ->where('slug', 'not like', 'ds-%')
            ->delete();

        $rows = [];
        foreach ($items as $item) {
            $rows[] = [
                'slug' => $item['slug'],
                'name' => $item['name'],
                'muscle_group' => $item['muscle_group'],
                'secondary_muscles' => $item['secondary_muscles'] ?: null,
                'equipment' => $item['equipment'],
                'difficulty' => $item['difficulty'],
                'movement_pattern' => $item['movement_pattern'],
                'tempo' => $item['tempo'] ?: '2-1-2-0',
                'gif_url' => $item['gif_url'],
                'thumb_url' => $item['thumb_url'],
                'form_cues' => json_encode($item['form_cues'] ?? []),
                'mistakes' => null,
                'is_default' => true,
                'created_by_gym_id' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            Exercise::query()->upsert(
                $chunk,
                ['slug'],
                ['name', 'muscle_group', 'secondary_muscles', 'equipment', 'difficulty', 'movement_pattern', 'tempo', 'gif_url', 'thumb_url', 'form_cues', 'is_default', 'updated_at']
            );
        }

        $this->command?->info('Seeded '.count($rows).' exercises from the full dataset (1,324 GIFs & thumbnails).');
    }
}
