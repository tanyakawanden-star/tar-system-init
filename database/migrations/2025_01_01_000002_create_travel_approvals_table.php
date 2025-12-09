<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTravelApprovalsTable extends Migration
{
    public function up()
    {
        Schema::create('travel_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_request_id')->constrained('travel_requests')->onDelete('cascade');
            $table->foreignId('approver_id')->constrained('users');
            $table->enum('level', ['supervisor','md']);
            $table->enum('decision', ['pending','approved','rejected'])->default('pending');
            $table->text('remarks')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('travel_approvals');
    }
}
