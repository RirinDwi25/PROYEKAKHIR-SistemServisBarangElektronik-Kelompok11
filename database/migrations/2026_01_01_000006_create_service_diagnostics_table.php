<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('service_diagnostics', function (Blueprint $table) {
   $table->id();
   $table->foreignId('service_order_id')->index()->constrained('service_orders')->restrictOnDelete();
   $table->foreignId('technician_id')->index()->constrained('users')->restrictOnDelete();
   $table->text('diagnosis');
   $table->text('recommendation')->nullable();
   $table->timestamps();
  });
 }
 public function down(): void { Schema::dropIfExists('service_diagnostics'); }
};
