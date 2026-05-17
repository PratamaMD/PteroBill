<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('pterodactyl_settings', function (Blueprint $table) {
            $table->id();
            $table->string('panel_url');
            $table->string('api_key');
            $table->string('client_api_key')->nullable();
            $table->boolean('ssl_verify')->default(true);
            $table->integer('timeout')->default(30);
            $table->integer('connect_timeout')->default(10);
            $table->boolean('status')->default(false);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pterodactyl_settings'); }
};