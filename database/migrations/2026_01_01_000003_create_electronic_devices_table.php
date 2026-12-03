<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('electronic_devices', function (Blueprint $table) {
   $table->id();
   $table->foreignId('customer_id')->index()->constrained('customers')->restrictOnDelete();
   $table->foreignId('category_id')->index()->constrained('electronic_categories')->restrictOnDelete();
   $table->string('brand');
   $table->string('model');
   $table->string('serial_number')->nullable();
   $table->timestamps();
   $table->unique(['id','customer_id']);
  });
 }
 public function down(): void { Schema::dropIfExists('electronic_devices'); }
};
