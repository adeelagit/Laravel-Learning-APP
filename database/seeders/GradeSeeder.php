<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grades')->insert([
            ['level' => 1, 'name' => 'Grade 1'],
            ['level' => 2, 'name' => 'Grade 2'],
            ['level' => 3, 'name' => 'Grade 3'],
            ['level' => 4, 'name' => 'Grade 4'],
        ]);
    }
}
