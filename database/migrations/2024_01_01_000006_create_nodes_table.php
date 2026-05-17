<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('nodes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pterodactyl_id');
            $table->string('uuid');
            $table->string('name');
            $table->string('fqdn');
            $table->string('scheme', 10)->default('https');
            $table->boolean('behind_proxy')->default(false);
            $table->boolean('public')->default(true);
            $table->string('location_id')->nullable();
            $table->string('location_name')->nullable();
            $table->bigInteger('memory')->default(0);
            $table->bigInteger('memory_overallocate')->default(0);
            $table->bigInteger('disk')->default(0);
            $table->bigInteger('disk_overallocate')->default(0);
            $table->bigInteger('upload_size')->default(100);
            $table->integer('daemon_listen')->default(8080);
            $table->integer('daemon_sftp')->default(2022);
            $table->string('daemon_base')->default('/var/lib/pterodactyl');
            $table->decimal('price_per_mb_memory', 15, 2)->default(0);
            $table->decimal('price_per_mb_disk', 15, 2)->default(0);
            $table->decimal('price_per_cpu', 15, 2)->default(0);
            $table->string('status', 20)->default('online');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('nodes'); }
};