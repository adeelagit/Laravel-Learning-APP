<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSkillAndDifficultyToLessonContentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lesson_contents', function (Blueprint $table) {
            $table->unsignedBigInteger('skill_type_id')->nullable()->after('grade_id');
            $table->enum('difficulty_level', ['Easy', 'Medium', 'Hard'])->default('Easy')->after('skill_type_id');

            $table->foreign('skill_type_id')->references('id')->on('skill_types')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lesson_contents', function (Blueprint $table) {
            $table->dropForeign(['skill_type_id']);
            $table->dropColumn('skill_type_id');
            $table->dropColumn('difficulty_level');
        });
    }
}
