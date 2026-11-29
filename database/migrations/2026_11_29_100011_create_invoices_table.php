<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->unique()->constrained('work_orders')->restrictOnDelete();
            $table->string('invoice_number', 50)->unique();
            $table->timestamp('issued_at');
            $table->bigInteger('labor_amount');
            $table->bigInteger('parts_amount');
            $table->bigInteger('total_amount');
            $table->timestamp('finalized_at')->nullable();
            $table->timestamps();
        });
        if (in_array(DB::getDriverName(), ['mysql', 'pgsql'], true)) {
            DB::statement("ALTER TABLE invoices ADD CONSTRAINT ck_invoices_1 CHECK (labor_amount >= 0)");
            DB::statement("ALTER TABLE invoices ADD CONSTRAINT ck_invoices_2 CHECK (parts_amount >= 0)");
            DB::statement("ALTER TABLE invoices ADD CONSTRAINT ck_invoices_3 CHECK (total_amount = labor_amount + parts_amount)");
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
