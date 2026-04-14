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
        Schema::create('comments',function(Blueprint $table){
            $table->id();
            $table->bigInteger('id_users')->unsigned()
                    ->nullable(false);
            $table->bigInteger('id_tasks')->nullable(false)->unsigned();
            $table->text('description_comment');

            $table->foreign('id_tasks')
                    ->references('id')
                        ->on('tasks');

            $table->foreign('id_users')
                    ->references('id')
                        ->on('users');

            $table->timestamp('updated_at');
            $table->timestamp('created_at');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::drop('comments');
    }
};
