<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Matikan dulu foreign key checks supaya bisa drop parent/child
        Schema::disableForeignKeyConstraints();

        // Hapus tabel approval lama (tidak dipakai lagi)
        Schema::dropIfExists('travel_approvals');

        // Hapus tabel travel_requests lama
        Schema::dropIfExists('travel_requests');

        // Hidupkan lagi foreign key checks
        Schema::enableForeignKeyConstraints();

        // Buat ulang travel_requests dengan struktur baru
        Schema::create('travel_requests', function (Blueprint $table) {
            $table->id();

            // Relasi ke users
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Nomor TA
            $table->string('ta_number')->unique();

            // Data karyawan
            $table->string('employee_number')->nullable();
            $table->string('department')->nullable();
            $table->string('position')->nullable();

            // Detail perjalanan
            $table->string('destination');        // tujuan
            $table->text('purpose');              // keperluan
            $table->date('departure_date');       // tanggal berangkat
            $table->date('return_date');          // tanggal kembali
            $table->string('travel_type')->default('domestic'); // domestic / overseas
            $table->string('transport_mode', 50); // pesawat / kereta / mobil, dll
            $table->text('remarks')->nullable();  // catatan tambahan

            // Estimasi biaya
            $table->string('currency', 10)->default('IDR');
            $table->decimal('cost_ticket',    15, 2)->default(0);
            $table->decimal('cost_hotel',     15, 2)->default(0);
            $table->decimal('cost_daily',     15, 2)->default(0);
            $table->decimal('cost_other',     15, 2)->default(0);
            $table->decimal('estimated_cost', 15, 2)->default(0);

            // Cash advance
            $table->boolean('need_advance')->default(false);
            $table->decimal('advance_amount', 15, 2)->default(0);

            // Approval manager
            $table->string('manager_approval_status', 20)->default('pending');
            $table->unsignedBigInteger('manager_approved_by')->nullable();
            $table->timestamp('manager_approved_at')->nullable();
            $table->text('manager_approval_note')->nullable();

            // Approval finance
            $table->string('finance_approval_status', 20)->default('pending');
            $table->unsignedBigInteger('finance_approved_by')->nullable();
            $table->timestamp('finance_approved_at')->nullable();
            $table->text('finance_approval_note')->nullable();

            // Approval director
            $table->string('director_approval_status', 20)->default('pending');
            $table->unsignedBigInteger('director_approved_by')->nullable();
            $table->timestamp('director_approved_at')->nullable();
            $table->text('director_approval_note')->nullable();

            // Reimbursement
            $table->string('reimbursement_status', 20)->default('none'); // none/submitted/settled
            $table->decimal('actual_ticket',  15, 2)->default(0);
            $table->decimal('actual_hotel',   15, 2)->default(0);
            $table->decimal('actual_daily',   15, 2)->default(0);
            $table->decimal('actual_other',   15, 2)->default(0);
            $table->decimal('actual_total',   15, 2)->default(0);

            // Settlement hasil reimbursement
            $table->decimal('settlement_amount', 15, 2)->default(0);
            $table->string('settlement_type', 30)->default('none');
            // none / pay_to_employee / refund_to_company

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('travel_requests');
        Schema::dropIfExists('travel_approvals');
        Schema::enableForeignKeyConstraints();
    }
};
