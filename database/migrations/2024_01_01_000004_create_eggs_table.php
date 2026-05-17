<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('eggs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pterodactyl_id');
            $table->string('uuid');
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('nest_id');
            $table->string('nest_name');
            $table->string('author')->nullable();
            $table->json('docker_images')->nullable();
            $table->json('config_files')->nullable();
            $table->json('config_startup')->nullable();
            $table->json('config_logs')->nullable();
            $table->json('config_stop')->nullable();
            $table->json('variables')->nullable();
            $table->string('startup_cmd')->nullable();
            $table->string('thumbnail')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('eggs'); }
};