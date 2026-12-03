<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('service_spare_parts', function (Blueprint $table) {
   $table->id();
   $table->foreignId('service_order_id')->index()->constrained('service_orders')->restrictOnDelete();
   $table->foreignId('spare_part_id')->index()->constrained('spare_parts')->restrictOnDelete();
   $table->unsignedInteger('quantity')->default(1);
   $table->decimal('unit_price', 14, 2);
   $table->foreignId('recorded_by')->nullable()->index()->constrained('users')->restrictOnDelete();
   $table->string('usage_reference')->unique();
   $table->timestamps();
  });
 }
 public function down(): void { Schema::dropIfExists('service_spare_parts'); }
};
