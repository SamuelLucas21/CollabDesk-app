<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members_list', function (Blueprint $table) {
            $table->foreignId('id_project')
                ->constrained('projects')
                    ->cascadeOnDelete();

            $table->foreignId('id_member')
                ->constrained('users')
                    ->cascadeOnDelete();

            $table->string('function', 50)->nullable();
            $table->enum('role', ['owner', 'member', 'guest'])->default('member');

            $table->timestamps();

            $table->unique(['id_project', 'id_member']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members_list');
    }
};
