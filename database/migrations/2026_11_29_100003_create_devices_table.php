<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->index('customer_id');
            $table->foreignId('device_category_id')->constrained('device_categories')->restrictOnDelete();
            $table->index('device_category_id');
            $table->string('name', 150);
            $table->string('brand', 100);
            $table->string('model', 100)->nullable();
            $table->string('serial_number', 150)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
