<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('egg_id');
            $table->unsignedBigInteger('nest_id');
            $table->unsignedBigInteger('node_id')->nullable();
            $table->integer('cpu_limit')->default(100);
            $table->integer('memory')->default(1024);
            $table->integer('disk')->default(5120);
            $table->integer('swap')->default(0);
            $table->integer('io')->default(500);
            $table->integer('databases')->default(1);
            $table->integer('allocations')->default(1);
            $table->integer('backups')->default(1);
            $table->decimal('price_monthly', 15, 2)->default(0);
            $table->decimal('price_quarterly', 15, 2)->default(0);
            $table->decimal('price_semiannually', 15, 2)->default(0);
            $table->decimal('price_annually', 15, 2)->default(0);
            $table->string('currency', 3)->default('IDR');
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->json('environment_variables')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('plans'); }
};