<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('warranty_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warranty_id')->constrained('warranties')->restrictOnDelete();
            $table->index('warranty_id');
            $table->foreignId('repair_order_id')->nullable()->unique()->constrained('work_orders')->restrictOnDelete();
            $table->foreignId('technician_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->index('technician_id');
            $table->string('claim_code', 50)->unique();
            $table->text('complaint');
            $table->text('inspection_result')->nullable();
            $table->text('customer_resolution')->nullable();
            $table->timestamp('claim_date');
            $table->timestamp('received_at')->nullable();
            $table->string('status', 30)->default('submitted');
            $table->text('notes')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->index('processed_by');
            $table->index(['status', 'claim_date']);
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('warranty_claims');
    }
};
