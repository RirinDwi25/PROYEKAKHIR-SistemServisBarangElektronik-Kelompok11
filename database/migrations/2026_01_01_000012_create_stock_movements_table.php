<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('stock_movements', function (Blueprint $table) {
   $table->id();
   $table->foreignId('spare_part_id')->index()->constrained('spare_parts')->restrictOnDelete();
   $table->foreignId('service_spare_part_id')->nullable()->unique()->constrained('service_spare_parts')->restrictOnDelete();
   $table->string('type', 32);
   $table->unsignedInteger('quantity')->default(1);
   $table->unsignedInteger('stock_before')->default(0);
   $table->unsignedInteger('stock_after')->default(0);
   $table->foreignId('created_by')->nullable()->index()->constrained('users')->restrictOnDelete();
   $table->text('notes')->nullable();
   $table->timestamps();
  });
 }
 public function down(): void { Schema::dropIfExists('stock_movements'); }
};
