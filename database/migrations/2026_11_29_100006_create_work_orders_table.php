<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->string('service_code', 50)->unique();
            $table->foreignId('device_id')->constrained('devices')->restrictOnDelete();
            $table->index('device_id');
            $table->foreignId('queue_id')->nullable()->unique()->constrained('queues')->restrictOnDelete();
            $table->foreignId('technician_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->index('technician_id');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->index('created_by');
            $table->text('complaint');
            $table->text('diagnosis')->nullable();
            $table->text('internal_notes')->nullable();
            $table->text('repair_summary')->nullable();
            $table->string('priority', 20)->default('normal');
            $table->string('status', 30)->default('pending');
            $table->timestamp('received_at');
            $table->timestamp('estimated_completion_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->bigInteger('estimated_cost')->default(0);
            $table->bigInteger('labor_cost')->default(0);
            $table->string('tracking_pin_hash', 255);
            $table->index(['technician_id', 'status']);
            $table->index(['status', 'estimated_completion_at']);
            $table->timestamps();
        });
        if (in_array(DB::getDriverName(), ['mysql', 'pgsql'], true)) {
            DB::statement("ALTER TABLE work_orders ADD CONSTRAINT ck_work_orders_1 CHECK (estimated_cost >= 0)");
            DB::statement("ALTER TABLE work_orders ADD CONSTRAINT ck_work_orders_2 CHECK (labor_cost >= 0)");
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('work_orders');
    }
};
