<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spare_part_id')->constrained('spare_parts')->restrictOnDelete();
            $table->index('spare_part_id');
            $table->foreignId('work_order_id')->nullable()->constrained('work_orders')->restrictOnDelete();
            $table->index('work_order_id');
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->index('user_id');
            $table->string('movement_type', 30);
            $table->integer('quantity');
            $table->integer('stock_before');
            $table->integer('stock_after');
            $table->text('notes')->nullable();
            $table->string('operation_key', 64)->unique();
            $table->timestamps();
        });
        if (in_array(DB::getDriverName(), ['mysql', 'pgsql'], true)) {
            DB::statement("ALTER TABLE stock_movements ADD CONSTRAINT ck_stock_movements_1 CHECK (quantity > 0)");
            DB::statement("ALTER TABLE stock_movements ADD CONSTRAINT ck_stock_movements_2 CHECK (stock_before >= 0)");
            DB::statement("ALTER TABLE stock_movements ADD CONSTRAINT ck_stock_movements_3 CHECK (stock_after >= 0)");
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
