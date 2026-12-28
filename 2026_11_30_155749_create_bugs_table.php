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
        Schema::create('bugs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('project_name', 150);
            $table->string('reported_by', 100);
            $table->string('assigned_to', 100)->nullable();
            $table->string('category', 100);
            $table->enum('priority', ['Low', 'Medium', 'High', 'Critical'])
                ->default('Medium');
            $table->enum('status', ['Open', 'In Progress', 'Resolved', 'Closed'])
                ->default('Open');
            $table->string('screenshot')->nullable();
            $table->date('reported_date');
            $table->date('expected_resolution_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bugs');
    }
};
