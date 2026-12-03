<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('payment_histories', function (Blueprint $table) {
   $table->id();
   $table->foreignId('payment_id')->index()->constrained('payments')->restrictOnDelete();
   $table->string('old_status', 32)->nullable();
   $table->string('new_status', 32);
   $table->text('reason')->nullable();
   $table->foreignId('changed_by')->nullable()->index()->constrained('users')->restrictOnDelete();
   $table->timestamps();
  });
 }
 public function down(): void { Schema::dropIfExists('payment_histories'); }
};
