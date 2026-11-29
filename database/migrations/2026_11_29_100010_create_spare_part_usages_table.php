<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('spare_part_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained('work_orders')->restrictOnDelete();
            $table->index('work_order_id');
            $table->foreignId('spare_part_id')->constrained('spare_parts')->restrictOnDelete();
            $table->index('spare_part_id');
            $table->integer('quantity');
            $table->bigInteger('unit_cost');
            $table->bigInteger('unit_price');
            $table->boolean('is_warranty_covered')->default(false);
            $table->foreignId('stock_movement_id')->unique()->constrained('stock_movements')->restrictOnDelete();
            $table->timestamps();
        });
        if (in_array(DB::getDriverName(), ['mysql', 'pgsql'], true)) {
            DB::statement("ALTER TABLE spare_part_usages ADD CONSTRAINT ck_spare_part_usages_1 CHECK (quantity > 0)");
            DB::statement("ALTER TABLE spare_part_usages ADD CONSTRAINT ck_spare_part_usages_2 CHECK (unit_cost >= 0)");
            DB::statement("ALTER TABLE spare_part_usages ADD CONSTRAINT ck_spare_part_usages_3 CHECK (unit_price >= 0)");
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('spare_part_usages');
    }
};
