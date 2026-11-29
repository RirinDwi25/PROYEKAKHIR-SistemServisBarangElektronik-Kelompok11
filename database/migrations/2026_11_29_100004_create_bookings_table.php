<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 50)->unique();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->index('customer_id');
            $table->foreignId('device_id')->constrained('devices')->restrictOnDelete();
            $table->index('device_id');
            $table->text('complaint');
            $table->timestamp('scheduled_at');
            $table->string('status', 30)->default('pending');
            $table->timestamp('checked_in_at')->nullable();
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->index('confirmed_by');
            $table->text('notes')->nullable();
            $table->index(['scheduled_at', 'status']);
            $table->index(['device_id', 'status']);
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
