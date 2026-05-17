<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('servers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pterodactyl_id');
            $table->string('uuid');
            $table->string('uuid_short', 8);
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('plan_id')->nullable();
            $table->unsignedBigInteger('node_id');
            $table->unsignedBigInteger('egg_id');
            $table->unsignedBigInteger('nest_id');
            $table->integer('cpu_limit')->default(100);
            $table->integer('memory')->default(1024);
            $table->integer('disk')->default(5120);
            $table->integer('swap')->default(0);
            $table->integer('io')->default(500);
            $table->integer('databases')->default(0);
            $table->integer('allocations')->default(0);
            $table->integer('backups')->default(0);
            $table->string('status', 20)->default('creating');
            $table->string('suspension_reason')->nullable();
            $table->timestamp('suspended_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->string('billing_cycle', 20)->default('monthly');
            $table->decimal('price', 15, 2)->default(0);
            $table->string('currency', 3)->default('IDR');
            $table->boolean('auto_renew')->default(true);
            $table->boolean('is_suspended')->default(false);
            $table->string('identifier')->unique();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('plan_id')->references('id')->on('plans')->onDelete('set null');
        });
    }
    public function down(): void { Schema::dropIfExists('servers'); }
};