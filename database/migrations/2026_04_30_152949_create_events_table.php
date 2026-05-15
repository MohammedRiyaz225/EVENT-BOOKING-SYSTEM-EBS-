<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->date('date');
            $table->time('time')->nullable();
            $table->string('location');
            $table->decimal('price', 10, 2)->default(0);
            $table->unsignedInteger('capacity')->default(100);
            $table->unsignedInteger('booked_seats')->default(0);
            $table->string('image')->nullable();
            $table->string('category')->default('General');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
