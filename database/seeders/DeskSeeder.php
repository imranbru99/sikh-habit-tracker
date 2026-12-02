<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\RehatCheck::query()->updateOrCreate(
            ['practice_name' => 'Practice 1'],
            [
                'practice_name' => 'Practice 1',
                'checked_on' => '2026-12-02',
                'kept' => true,
                'streak' => 3,
                'missed' => true,
                'limb' => 'nitnem',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\RehatCheck::query()->updateOrCreate(
            ['practice_name' => 'Practice 2'],
            [
                'practice_name' => 'Practice 2',
                'checked_on' => '2026-12-03',
                'kept' => false,
                'streak' => 7,
                'missed' => false,
                'limb' => 'seva',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\RehatCheck::query()->updateOrCreate(
            ['practice_name' => 'Practice 3'],
            [
                'practice_name' => 'Practice 3',
                'checked_on' => '2026-12-04',
                'kept' => true,
                'streak' => 11,
                'missed' => true,
                'limb' => 'simran',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Rehatabit Gurdwara',
                'reach' => 'desk1@sikh-habit-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'granthi',
                'place_name' => 'Rehatabit Gurdwara',
                'reach' => 'desk2@sikh-habit-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'sevadar',
                'place_name' => 'Rehatabit Gurdwara',
                'reach' => 'desk3@sikh-habit-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
    }
}
