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

        Schema::create('projects', function (Blueprint $table){

            $table->id();
            $table->string("project_title")
                        ->nullable(false);
            $table->text('description')
                        ->nullable(false);
            $table->bigInteger('id_owner')
                        ->unsigned();
            $table->foreign('id_owner')
                        ->references('id')
                            ->on('users');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
