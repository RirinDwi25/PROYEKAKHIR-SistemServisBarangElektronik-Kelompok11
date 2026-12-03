<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('payments',function(Blueprint $t){$t->unsignedInteger('revision')->default(0); $t->index(['status','paid_at'],'payments_status_paid_idx');});
  Schema::table('payment_histories',function(Blueprint $t){$t->json('before_data')->nullable(); $t->json('after_data')->nullable();});
  Schema::create('payment_proofs',function(Blueprint $t){
   $t->uuid('id')->primary(); $t->foreignId('payment_id')->constrained('payments')->restrictOnDelete();
   $t->foreignId('uploaded_by')->constrained('users')->restrictOnDelete(); $t->string('mime',80); $t->unsignedInteger('size'); $t->string('sha256',64); $t->longText('content_base64'); $t->timestamps();
  });
 }
 public function down(): void {
  Schema::dropIfExists('payment_proofs');
  Schema::table('payment_histories',function(Blueprint $t){$t->dropColumn(['before_data','after_data']);});
  Schema::table('payments',function(Blueprint $t){$t->dropIndex('payments_status_paid_idx');$t->dropColumn('revision');});
 }
};
