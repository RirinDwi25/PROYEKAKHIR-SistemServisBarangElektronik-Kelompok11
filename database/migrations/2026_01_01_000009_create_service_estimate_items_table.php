<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('service_estimate_items', function (Blueprint $table) {
   $table->id();
   $table->foreignId('estimate_id')->index()->constrained('service_estimates')->restrictOnDelete();
   $table->foreignId('service_type_id')->nullable()->index()->constrained('service_types')->restrictOnDelete();
   $table->foreignId('spare_part_id')->nullable()->index()->constrained('spare_parts')->restrictOnDelete();
   $table->string('description');
   $table->unsignedInteger('quantity')->default(1);
   $table->decimal('unit_price', 14, 2);
   $table->decimal('subtotal', 14, 2);
   $table->timestamps();
  });
 }
 public function down(): void { Schema::dropIfExists('service_estimate_items'); }
};
