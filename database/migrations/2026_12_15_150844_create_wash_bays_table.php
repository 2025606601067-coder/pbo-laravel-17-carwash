<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('wash_bays', function (Blueprint $table): void {
            $table->id();
            $table->string('bay_code', 15)->unique();
            $table->string('name');
            $table->string('bay_type'); // wash | detailing
            $table->string('status')->default('available'); // available | occupied | maintenance
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wash_bays');
    }
};