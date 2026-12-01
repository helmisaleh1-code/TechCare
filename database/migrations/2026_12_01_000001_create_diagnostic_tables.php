<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('diagnostic_codes', function (Blueprint $table) {
            $table->id();
            $table->string('token_hash', 64)->unique();
            $table->foreignId('issued_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('expires_at')->index();
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });
        Schema::create('diagnostics', function (Blueprint $table) {
            $table->id();
            $table->uuid('diagnostic_code')->unique();
            $table->foreignId('diagnostic_code_id')->unique()->constrained('diagnostic_codes')->restrictOnDelete();
            $table->json('report');
            $table->timestamp('consented_at');
            $table->string('status')->default('pending')->index();
            $table->text('technician_note')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('diagnostics');
        Schema::dropIfExists('diagnostic_codes');
    }
};
