<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('stock_movements',function(Blueprint $t){ $t->string('request_reference',36)->nullable(); $t->unique(['spare_part_id','request_reference'],'stock_part_request_unique'); });
  Schema::table('service_spare_parts',function(Blueprint $t){
   $t->foreignId('estimate_item_id')->nullable()->constrained('service_estimate_items')->restrictOnDelete();
   $t->timestamp('returned_at')->nullable();
   $t->foreignId('returned_by')->nullable()->constrained('users')->restrictOnDelete();
   $t->foreignId('return_movement_id')->nullable()->unique()->constrained('stock_movements')->restrictOnDelete();
  });
 }
 public function down(): void {
  Schema::table('service_spare_parts',function(Blueprint $t){ $t->dropForeign(['estimate_item_id']); $t->dropForeign(['returned_by']); $t->dropForeign(['return_movement_id']); $t->dropUnique(['return_movement_id']); });
  Schema::table('service_spare_parts',fn(Blueprint $t)=>$t->dropColumn(['estimate_item_id','returned_at','returned_by','return_movement_id']));
  Schema::table('stock_movements',fn(Blueprint $t)=>$t->dropUnique('stock_part_request_unique'));
  Schema::table('stock_movements',fn(Blueprint $t)=>$t->dropColumn('request_reference'));
 }
};
