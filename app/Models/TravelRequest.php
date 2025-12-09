<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TravelRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ta_number',

        'employee_number',
        'department',
        'position',

        'destination',
        'purpose',
        'departure_date',
        'return_date',
        'travel_type',
        'transport_mode',
        'remarks',

        'currency',
        'cost_ticket',
        'cost_hotel',
        'cost_daily',
        'cost_other',
        'estimated_cost',

        'need_advance',
        'advance_amount',

        // Approval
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

        // Reimbursement
        'reimbursement_status',
        'actual_ticket',
        'actual_hotel',
        'actual_daily',
        'actual_other',
        'actual_total',
        'settlement_amount',
        'settlement_type',
    ];

    protected $casts = [
        'departure_date' => 'date',
        'return_date'    => 'date',
        'need_advance'   => 'boolean',

        'manager_approved_at'  => 'datetime',
        'finance_approved_at'  => 'datetime',
        'director_approved_at' => 'datetime',

        'cost_ticket'    => 'decimal:2',
        'cost_hotel'     => 'decimal:2',
        'cost_daily'     => 'decimal:2',
        'cost_other'     => 'decimal:2',
        'estimated_cost' => 'decimal:2',
        'advance_amount' => 'decimal:2',

        'actual_ticket'  => 'decimal:2',
        'actual_hotel'   => 'decimal:2',
        'actual_daily'   => 'decimal:2',
        'actual_other'   => 'decimal:2',
        'actual_total'   => 'decimal:2',
        'settlement_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
