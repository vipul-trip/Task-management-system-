<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->increments('id');
            $table->text('title');
            $table->longText('description')->nullable();
            $table->set('priority',['low','medium','high'])->default('low');
            $table->boolean('status')->default(1);
            $table->set('type',['bug','issue','modify','new'])->default('new');
            $table->set('state',['pending','assigned','in-progress','in-review','hold','completed'])->default('pending');
            $table->integer('assign_to')->unsigned()->nullable();
            $table->date('assigned_date')->nullable();
            $table->date('due_date')->nullable();
            $table->timestamps();
            $table->foreign('assign_to')->references('id')->on('users')->onDelete('set null');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
