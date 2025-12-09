<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('travel_requests', function (Blueprint $table) {
            // --- APPROVAL FIELDS ---

            // Manager
            $table->enum('manager_approval_status', ['pending', 'approved', 'rejected'])
                ->default('pending')
                ->after('advance_amount');
            $table->string('manager_approved_by', 100)->nullable()->after('manager_approval_status');
            $table->timestamp('manager_approved_at')->nullable()->after('manager_approved_by');
            $table->text('manager_approval_note')->nullable()->after('manager_approved_at');

            // Finance
            $table->enum('finance_approval_status', ['pending', 'approved', 'rejected'])
                ->default('pending')
                ->after('manager_approval_note');
            $table->string('finance_approved_by', 100)->nullable()->after('finance_approval_status');
            $table->timestamp('finance_approved_at')->nullable()->after('finance_approved_by');
            $table->text('finance_approval_note')->nullable()->after('finance_approved_at');

            // Director
            $table->enum('director_approval_status', ['pending', 'approved', 'rejected'])
                ->default('pending')
                ->after('finance_approval_note');
            $table->string('director_approved_by', 100)->nullable()->after('director_approval_status');
            $table->timestamp('director_approved_at')->nullable()->after('director_approved_by');
            $table->text('director_approval_note')->nullable()->after('director_approved_at');

            // --- REIMBURSEMENT FIELDS ---

            $table->enum('reimbursement_status', ['none', 'pending', 'submitted', 'closed'])
                ->default('none')
                ->after('director_approval_note');

            $table->decimal('actual_ticket', 15, 2)->nullable()->default(0)->after('reimbursement_status');
            $table->decimal('actual_hotel', 15, 2)->nullable()->default(0)->after('actual_ticket');
            $table->decimal('actual_daily', 15, 2)->nullable()->default(0)->after('actual_hotel');
            $table->decimal('actual_other', 15, 2)->nullable()->default(0)->after('actual_daily');
            $table->decimal('actual_total', 15, 2)->nullable()->default(0)->after('actual_other');

            $table->decimal('settlement_amount', 15, 2)->nullable()->default(0)->after('actual_total');
            $table->enum('settlement_type', ['none', 'pay_to_employee', 'refund_to_company'])
                ->default('none')
                ->after('settlement_amount');
        });
    }

    public function down(): void
    {
        Schema::table('travel_requests', function (Blueprint $table) {
            $table->dropColumn([
                'manager_approval_status',
                'manager_approved_by',
                'manager_approved_at',
                'manager_approval_note',

                'finance_approval_status',
                'finance_approved_by',
                'finance_approved_at',
                'finance_approval_note',

                'director_approval_status',
                'director_approved_by',
                'director_approved_at',
                'director_approval_note',

                'reimbursement_status',
                'actual_ticket',
                'actual_hotel',
                'actual_daily',
                'actual_other',
                'actual_total',
                'settlement_amount',
                'settlement_type',
            ]);
        });
    }
};
