<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('service_orders', function (Blueprint $table) {
   $table->id();
   $table->string('ticket_number')->unique();
   $table->foreignId('customer_id')->index()->constrained('customers')->restrictOnDelete();
   $table->foreignId('device_id')->index()->constrained('electronic_devices')->restrictOnDelete();
   $table->foreignId('technician_id')->nullable()->index()->constrained('users')->restrictOnDelete();
   $table->foreignId('received_by')->nullable()->index()->constrained('users')->restrictOnDelete();
   $table->text('complaint');
   $table->string('status', 32)->index()->default('pending');
   $table->timestamp('received_at')->nullable();
   $table->timestamp('completed_at')->nullable();
   $table->timestamp('delivered_at')->nullable();
   $table->string('tracking_token_hash')->nullable()->unique();
   $table->timestamps();
   $table->index(['technician_id','status']);
   $table->index(['customer_id','status']);
   $table->foreign(['device_id','customer_id'])->references(['id','customer_id'])->on('electronic_devices')->restrictOnDelete();
  });
 }
 public function down(): void { Schema::dropIfExists('service_orders'); }
};
