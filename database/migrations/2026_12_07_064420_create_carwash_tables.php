<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'user'])->default('user')->after('email');
        });

        Schema::create('vehicle_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price_multiplier', 4, 2)->default(1.00);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('service_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['express_wash', 'ceramic_coating']);
            $table->decimal('base_price', 12, 2);
            $table->integer('base_duration_minutes');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('staffs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('specialty');
            $table->enum('status', ['available', 'busy', 'off'])->default('available');
            $table->timestamps();
        });

        Schema::create('memberships', function (Blueprint $table) {
            $table->id();
            $table->string('member_code')->unique();
            $table->string('customer_name');
            $table->string('plate_number');
            $table->string('phone');
            $table->enum('tier', ['silver', 'gold', 'platinum'])->default('silver');
            $table->integer('wash_count')->default(0);
            $table->timestamps();
        });

        Schema::create('wash_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('queue_code')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('staff_id')->constrained('staffs')->cascadeOnDelete();
            $table->foreignId('membership_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->string('plate_number');
            $table->unsignedTinyInteger('bay_number');
            $table->integer('coating_layers')->default(1);
            $table->boolean('include_vacuum')->default(false);
            $table->decimal('subtotal', 12, 2);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total_price', 12, 2);
            $table->integer('estimated_minutes');
            $table->enum('status', ['waiting', 'washing', 'finishing', 'completed'])->default('waiting');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wash_transactions');
        Schema::dropIfExists('memberships');
        Schema::dropIfExists('staffs');
        Schema::dropIfExists('service_packages');
        Schema::dropIfExists('vehicle_types');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};