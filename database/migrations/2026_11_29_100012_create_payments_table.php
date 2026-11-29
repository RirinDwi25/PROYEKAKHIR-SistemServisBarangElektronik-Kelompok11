<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->restrictOnDelete();
            $table->index('invoice_id');
            $table->foreignId('received_by')->constrained('users')->restrictOnDelete();
            $table->index('received_by');
            $table->string('payment_code', 50)->unique();
            $table->timestamp('payment_date');
            $table->bigInteger('amount');
            $table->string('payment_method', 30);
            $table->text('notes')->nullable();
            $table->string('operation_key', 64)->unique();
            $table->index(['payment_date']);
            $table->timestamps();
        });
        if (in_array(DB::getDriverName(), ['mysql', 'pgsql'], true)) {
            DB::statement("ALTER TABLE payments ADD CONSTRAINT ck_payments_1 CHECK (amount > 0)");
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
