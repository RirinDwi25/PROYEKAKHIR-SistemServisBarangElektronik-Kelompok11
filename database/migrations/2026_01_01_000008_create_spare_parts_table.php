<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('spare_parts', function (Blueprint $table) {
   $table->id();
   $table->string('code')->unique();
   $table->string('name');
   $table->decimal('purchase_price', 14, 2);
   $table->decimal('selling_price', 14, 2);
   $table->unsignedInteger('stock')->default(0);
   $table->unsignedInteger('minimum_stock')->default(0);
   $table->boolean('is_active')->default(true);
   $table->timestamps();
  });
 }
 public function down(): void { Schema::dropIfExists('spare_parts'); }
};
