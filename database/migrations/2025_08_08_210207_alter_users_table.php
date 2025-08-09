<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('grade'); 
            $table->float('progress')->default(0); // %
            $table->timestamp('last_login')->nullable();
            $table->boolean('status')->default(1); // 1=Active, 0=Inactive
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropColumn('grade');
            $table->dropColumn('progress');
            $table->dropColumn('last_login');

        });
    }
}
