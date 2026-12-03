<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('payments', function (Blueprint $table) {
   $table->id();
   $table->foreignId('service_order_id')->unique()->constrained('service_orders')->restrictOnDelete();
   $table->string('invoice_number')->unique();
   $table->decimal('service_fee', 14, 2);
   $table->decimal('spare_part_fee', 14, 2);
   $table->decimal('amount', 14, 2);
   $table->string('method', 32)->nullable();
   $table->string('proof_path')->nullable();
   $table->string('status', 32)->index()->default('unpaid');
   $table->timestamp('paid_at')->nullable();
   $table->foreignId('verified_by')->nullable()->index()->constrained('users')->restrictOnDelete();
   $table->timestamps();
  });
 }
 public function down(): void { Schema::dropIfExists('payments'); }
};
