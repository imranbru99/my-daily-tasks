<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mine_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('task');
            $table->string('mood');
            $table->string('stake');
            $table->boolean('done')->default(false);
            $table->text('private_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mine_tasks');
    }
};
