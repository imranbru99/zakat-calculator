<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ZakatYear::query()->updateOrCreate(
            ['hawl_label' => 'Hawl 1'],
            [
                'hawl_label' => 'Hawl 1',
                'due_on' => '2026-12-02',
                'wealth' => 18.50,
                'nisab_used' => 18.50,
                'zakat_due' => 18.50,
                'paid' => true,
                'madhhab' => 'hanafi',
                'working' => 'Notes for working notes on record 1.'
            ]
        );
        \App\Models\ZakatYear::query()->updateOrCreate(
            ['hawl_label' => 'Hawl 2'],
            [
                'hawl_label' => 'Hawl 2',
                'due_on' => '2026-12-03',
                'wealth' => 36.50,
                'nisab_used' => 36.50,
                'zakat_due' => 36.50,
                'paid' => false,
                'madhhab' => 'maliki',
                'working' => 'Notes for working notes on record 2.'
            ]
        );
        \App\Models\ZakatYear::query()->updateOrCreate(
            ['hawl_label' => 'Hawl 3'],
            [
                'hawl_label' => 'Hawl 3',
                'due_on' => '2026-12-04',
                'wealth' => 54.50,
                'nisab_used' => 54.50,
                'zakat_due' => 54.50,
                'paid' => true,
                'madhhab' => 'shafii',
                'working' => 'Notes for working notes on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Nisabcalc Masjid',
                'reach' => 'desk1@zakat-calculator.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Nisabcalc Masjid',
                'reach' => 'desk2@zakat-calculator.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Nisabcalc Masjid',
                'reach' => 'desk3@zakat-calculator.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
