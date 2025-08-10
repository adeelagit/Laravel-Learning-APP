<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SkillType;

class SkillTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $types = ['Counting', 'Geometry', 'Time', 'Money'];

        foreach ($types as $type) {
            SkillType::updateOrCreate(['name' => $type]);
        }
    }
}
