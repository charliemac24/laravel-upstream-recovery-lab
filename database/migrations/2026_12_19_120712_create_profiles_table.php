<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('profile_id')->unique();
            $table->string('name')->nullable();
            $table->text('bio')->nullable();
            $table->unsignedBigInteger('likes');
            $table->unsignedBigInteger('revision');
            $table->timestamp('last_attempt_at')->nullable();
            $table->timestamp('last_successful_refresh_at')->nullable();
            $table->timestamp('last_failure_at')->nullable();
            $table->text('last_failure_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
