<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('memberships', function (Blueprint $table): void {
            $table->id();
            $table->string('member_code', 25)->unique();
            $table->string('customer_name');
            $table->string('phone', 20);
            $table->string('plate_number', 20)->index();
            $table->string('tier')->default('silver'); // silver | gold | platinum
            $table->unsignedInteger('total_visits')->default(0);
            $table->date('expires_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memberships');
    }
};