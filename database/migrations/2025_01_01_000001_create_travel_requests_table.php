<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('travel_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('destination');
            $table->text('purpose')->nullable();

            $table->date('start_date');
            $table->date('end_date');

            $table->string('transport_mode')->nullable(); // Flight, Train, Car, etc
            $table->decimal('estimated_cost', 12, 2)->default(0);

            // draft, pending, approved, rejected
            $table->string('status')->default('draft');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel_requests');
    }
};
