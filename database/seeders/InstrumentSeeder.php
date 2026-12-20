<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Seeder;

class InstrumentSeeder extends Seeder
{
    public function run(): void
    {
        $instruments = [
            ['code' => 'FL-01', 'name' => 'Flute', 'section' => 'Woodwind', 'brand' => 'Yamaha', 'condition' => 'Good'],
            ['code' => 'TP-01', 'name' => 'Trumpet', 'section' => 'Brass', 'brand' => 'Bach', 'condition' => 'Needs repair'],
            ['code' => 'VN-01', 'name' => 'Violin', 'section' => 'Strings', 'brand' => 'Stentor', 'condition' => 'Good'],
            ['code' => 'SD-01', 'name' => 'Snare drum', 'section' => 'Percussion', 'brand' => 'Pearl', 'condition' => 'Fair'],
        ];

        // firstOrCreate looks for a match first, so running this twice does not add copies.
        foreach ($instruments as $instrument) {
            $section = Section::firstOrCreate(['name' => $instrument['section']]);
            unset($instrument['section']);

            $section->instruments()->firstOrCreate(['code' => $instrument['code']], $instrument);
        }
    }
}
