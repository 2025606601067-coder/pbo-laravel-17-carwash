<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('wash_orders', function (Blueprint $table): void {
            $table->id();
            $table->string('queue_number', 25)->unique();
            $table->string('plate_number', 20);
            $table->string('customer_name');
            $table->foreignId('vehicle_type_id')->constrained('vehicle_types')->restrictOnDelete();
            $table->foreignId('service_package_id')->constrained('service_packages')->restrictOnDelete();
            $table->foreignId('wash_bay_id')->constrained('wash_bays')->restrictOnDelete();
            $table->foreignId('membership_id')->nullable()->constrained('memberships')->nullOnDelete();
            $table->foreignId('staff_id')->constrained('users')->restrictOnDelete();
            $table->decimal('subtotal', 12, 2);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_price', 12, 2);
            $table->unsignedInteger('estimated_minutes');
            $table->string('status')->default('waiting'); // waiting | in_progress | completed | cancelled
            $table->text('notes')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wash_orders');
    }
};