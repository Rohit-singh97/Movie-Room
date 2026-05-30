<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('video_url');
            $table->unsignedBigInteger('host_id');
            $table->foreign('host_id')->references('id')->on('users')->onDelete('cascade');
            $table->enum('status', ['waiting', 'active', 'ended'])->default('waiting');
            $table->boolean('is_playing')->default(false);
            $table->float('current_time', 10, 3)->default(0);
            $table->timestamp('playback_updated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
