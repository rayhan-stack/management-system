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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string("title");
            $table->string("description")->nullable();
            $table->string("status")->default("not_started");
            $table->string("priority")->default("mid");
            $table->dateTime("deadline")->nullable();
            $table->foreignId("assigned_to")->constrained("users")->onDelete("cascade");
            $table->foreignId("created_by")->constrained("users")->onDelete("cascade");
            $table->foreignId("milestone_id")->nullable()->constrained("milestones")->onDelete("cascade");
            $table->timestamps();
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
