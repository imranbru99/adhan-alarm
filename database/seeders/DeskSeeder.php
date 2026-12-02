<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\AdhanSet::query()->updateOrCreate(
            ['alarm_label' => 'Alarm 1'],
            [
                'alarm_label' => 'Alarm 1',
                'salah_name' => 'fajr',
                'city_name' => 'City 1',
                'alarm_for' => '2026-12-02',
                'minutes_before' => 3,
                'voice_name' => 'Muadhin voice 1',
                'enabled' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\AdhanSet::query()->updateOrCreate(
            ['alarm_label' => 'Alarm 2'],
            [
                'alarm_label' => 'Alarm 2',
                'salah_name' => 'dhuhr',
                'city_name' => 'City 2',
                'alarm_for' => '2026-12-03',
                'minutes_before' => 7,
                'voice_name' => 'Muadhin voice 2',
                'enabled' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\AdhanSet::query()->updateOrCreate(
            ['alarm_label' => 'Alarm 3'],
            [
                'alarm_label' => 'Alarm 3',
                'salah_name' => 'asr',
                'city_name' => 'City 3',
                'alarm_for' => '2026-12-04',
                'minutes_before' => 11,
                'voice_name' => 'Muadhin voice 3',
                'enabled' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Adhanclock Masjid',
                'reach' => 'desk1@adhan-alarm.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Adhanclock Masjid',
                'reach' => 'desk2@adhan-alarm.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Adhanclock Masjid',
                'reach' => 'desk3@adhan-alarm.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
