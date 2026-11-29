<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('spare_parts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->bigInteger('purchase_price');
            $table->bigInteger('selling_price');
            $table->integer('stock')->default(0);
            $table->integer('minimum_stock')->default(0);
            $table->timestamps();
        });
        if (in_array(DB::getDriverName(), ['mysql', 'pgsql'], true)) {
            DB::statement("ALTER TABLE spare_parts ADD CONSTRAINT ck_spare_parts_1 CHECK (purchase_price >= 0)");
            DB::statement("ALTER TABLE spare_parts ADD CONSTRAINT ck_spare_parts_2 CHECK (selling_price >= 0)");
            DB::statement("ALTER TABLE spare_parts ADD CONSTRAINT ck_spare_parts_3 CHECK (stock >= 0)");
            DB::statement("ALTER TABLE spare_parts ADD CONSTRAINT ck_spare_parts_4 CHECK (minimum_stock >= 0)");
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('spare_parts');
    }
};
