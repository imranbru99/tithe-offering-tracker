<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\OfferingGift::query()->updateOrCreate(
            ['giver_name' => 'Giver 1'],
            [
                'giver_name' => 'Giver 1',
                'given_on' => '2026-12-02',
                'fund_name' => 'general',
                'amount' => 18.50,
                'receipt_sent' => true,
                'method' => 'cash',
                'memo' => 'Notes for memo on record 1.'
            ]
        );
        \App\Models\OfferingGift::query()->updateOrCreate(
            ['giver_name' => 'Giver 2'],
            [
                'giver_name' => 'Giver 2',
                'given_on' => '2026-12-03',
                'fund_name' => 'mission',
                'amount' => 36.50,
                'receipt_sent' => false,
                'method' => 'check',
                'memo' => 'Notes for memo on record 2.'
            ]
        );
        \App\Models\OfferingGift::query()->updateOrCreate(
            ['giver_name' => 'Giver 3'],
            [
                'giver_name' => 'Giver 3',
                'given_on' => '2026-12-04',
                'fund_name' => 'building',
                'amount' => 54.50,
                'receipt_sent' => true,
                'method' => 'card',
                'memo' => 'Notes for memo on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Almsledger Ministry',
                'reach' => 'desk1@tithe-offering-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Almsledger Ministry',
                'reach' => 'desk2@tithe-offering-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Almsledger Ministry',
                'reach' => 'desk3@tithe-offering-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
