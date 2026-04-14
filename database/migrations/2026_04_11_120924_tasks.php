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
        Schema::create('tasks', function(Blueprint $table){
            $table->id();
            $table->string('task_title')
                    ->nullable(false);
            $table->text('description');
            $table->string('status')
                    ->nullable(true)
                        ->default('New');
            $table->timestamp('created_at');
            $table->date('deadline')
                    ->nullable(false);
            $table->bigInteger('created_by')->unsigned()
                    ->nullable(false);
            $table->foreign('created_by')
                    ->references('id')->on('users');
            $table->foreignId('assigned_to')
                    ->nullable()
                        ->constrained('users')
                            ->nullOnDelete();
            $table->bigInteger('project_id')->unsigned();

            $table->foreign('project_id')
                    ->references('id')
                        ->on('projects')
                            ->cascadeOnDelete();

            $table->timestamp('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::drop('tasks');
    }
};
