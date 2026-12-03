<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('service_status_histories', function (Blueprint $table) {
   $table->id();
   $table->foreignId('service_order_id')->index()->constrained('service_orders')->restrictOnDelete();
   $table->string('old_status', 32)->nullable();
   $table->string('new_status', 32);
   $table->foreignId('changed_by')->nullable()->index()->constrained('users')->restrictOnDelete();
   $table->text('notes')->nullable();
   $table->timestamps();
  });
 }
 public function down(): void { Schema::dropIfExists('service_status_histories'); }
};
