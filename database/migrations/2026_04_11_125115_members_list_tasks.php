<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('members_list_tasks', function(Blueprint $table){
            $table->bigInteger('id_project')->unsigned();
            $table->bigInteger('id_member')->unsigned();

            $table->foreign('id_project')
                    ->references('id')
                        ->on('projects')
                            ->onDelete('cascade');

            $table->foreign('id_member')
                    ->references('id')
                        ->on('users');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::drop('members_list_tasks');
    }
};
