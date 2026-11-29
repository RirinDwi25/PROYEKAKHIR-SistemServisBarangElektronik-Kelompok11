<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->integer('queue_number');
            $table->date('queue_date');
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->index('customer_id');
            $table->foreignId('booking_id')->nullable()->unique()->constrained('bookings')->restrictOnDelete();
            $table->string('source', 20);
            $table->string('status', 30)->default('waiting');
            $table->timestamp('checked_in_at');
            $table->timestamp('called_at')->nullable();
            $table->timestamp('serving_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('served_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->index('served_by');
            $table->unique(['queue_date', 'queue_number']);
            $table->index(['queue_date', 'status']);
            $table->timestamps();
        });
        if (in_array(DB::getDriverName(), ['mysql', 'pgsql'], true)) {
            DB::statement("ALTER TABLE queues ADD CONSTRAINT ck_queues_1 CHECK (queue_number > 0)");
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};
