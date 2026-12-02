<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clear_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('task');
            $table->string('next_action');
            $table->boolean('clear')->default(false);
            $table->text('fog')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clear_tasks');
    }
};
