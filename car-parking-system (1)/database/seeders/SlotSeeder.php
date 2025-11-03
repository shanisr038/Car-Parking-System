<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Slot;

class SlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (range(1, 200) as $i) {
            Slot::firstOrCreate(
                ['slot_number' => 'A' . $i],
                ['is_occupied' => false] // Optional: default status
            );
        }
    }
}
