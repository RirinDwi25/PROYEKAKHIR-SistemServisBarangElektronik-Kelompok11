<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('service_estimates', function (Blueprint $table) {
   $table->id();
   $table->foreignId('service_order_id')->index()->constrained('service_orders')->restrictOnDelete();
   $table->unsignedInteger('version')->default(1);
   $table->decimal('total_amount', 14, 2);
   $table->string('approval_status', 32)->index()->default('pending');
   $table->timestamp('approved_at')->nullable();
   $table->foreignId('approved_by')->nullable()->index()->constrained('users')->restrictOnDelete();
   $table->text('approval_notes')->nullable();
   $table->timestamps();
   $table->unique(['service_order_id','version']);
  });
 }
 public function down(): void { Schema::dropIfExists('service_estimates'); }
};
