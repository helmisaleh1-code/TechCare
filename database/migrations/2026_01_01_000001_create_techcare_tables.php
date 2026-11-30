<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('users',fn(Blueprint $t)=>$t->string('role')->default('student'));
        Schema::create('services',function(Blueprint $t){
            $t->id(); $t->string('name'); $t->string('category')->unique(); $t->text('description'); $t->unsignedInteger('price'); $t->boolean('active')->default(true); $t->timestamps();
        });
        Schema::create('bookings',function(Blueprint $t){
            $t->id(); $t->string('code')->unique(); $t->foreignId('user_id')->constrained()->restrictOnDelete(); $t->foreignId('service_id')->constrained()->restrictOnDelete();
            $t->string('device'); $t->text('complaint'); $t->date('visit_date'); $t->unsignedInteger('estimated_price'); $t->string('status')->default('pending')->index(); $t->text('admin_note')->nullable(); $t->timestamps();
        });
    }
    public function down(): void {Schema::dropIfExists('bookings');Schema::dropIfExists('services');Schema::table('users',fn(Blueprint $t)=>$t->dropColumn('role'));}
};
