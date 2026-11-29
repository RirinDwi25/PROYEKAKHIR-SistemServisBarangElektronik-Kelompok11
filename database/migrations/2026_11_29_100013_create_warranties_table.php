<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('warranties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->unique()->constrained('work_orders')->restrictOnDelete();
            $table->string('warranty_code', 50)->unique();
            $table->integer('duration_days');
            $table->date('start_date');
            $table->date('end_date');
            $table->text('terms');
            $table->boolean('is_cancelled')->default(false);
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->index('created_by');
            $table->index(['end_date', 'is_cancelled']);
            $table->timestamps();
        });
        if (in_array(DB::getDriverName(), ['mysql', 'pgsql'], true)) {
            DB::statement("ALTER TABLE warranties ADD CONSTRAINT ck_warranties_1 CHECK (duration_days IN (7,14,30,60,90))");
            DB::statement("ALTER TABLE warranties ADD CONSTRAINT ck_warranties_2 CHECK (end_date >= start_date)");
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('warranties');
    }
};
