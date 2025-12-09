<?php

namespace App\Http\Controllers;

use App\Models\TravelRequest;
use Illuminate\Http\Request;

class TravelRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * List semua travel request.
     */
    public function index()
    {
        $requests = TravelRequest::with('user')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('travel_requests.index', compact('requests'));
    }

    /**
     * Tampilkan form pembuatan baru.
     */
    public function create()
    {
        return view('travel_requests.create');
    }

    /**
     * Simpan travel request baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            // Employee info
            'employee_number' => ['nullable', 'string', 'max:50'],
            'department'      => ['nullable', 'string', 'max:100'],
            'position'        => ['nullable', 'string', 'max:100'],

            // Travel details
            'destination'     => ['required', 'string', 'max:255'],
            'purpose'         => ['required', 'string'],
            'departure_date'  => ['required', 'date'],
            'return_date'     => ['required', 'date', 'after_or_equal:departure_date'],
            'travel_type'     => ['nullable', 'in:domestic,overseas'],
            'transport_mode'  => ['required', 'string', 'max:50'],
            'remarks'         => ['nullable', 'string'],

            // Cost estimation
            'currency'        => ['nullable', 'string', 'max:10'],
            'cost_ticket'     => ['nullable', 'numeric', 'min:0'],
            'cost_hotel'      => ['nullable', 'numeric', 'min:0'],
            'cost_daily'      => ['nullable', 'numeric', 'min:0'],
            'cost_other'      => ['nullable', 'numeric', 'min:0'],
            'estimated_cost'  => ['nullable', 'numeric', 'min:0'],

            // Cash advance
            'need_advance'    => ['nullable'],
            'advance_amount'  => ['nullable', 'numeric', 'min:0'],
        ]);

        $data['user_id'] = auth()->id();

        foreach (['cost_ticket', 'cost_hotel', 'cost_daily', 'cost_other', 'advance_amount'] as $field) {
            $data[$field] = isset($data[$field]) ? (float) $data[$field] : 0;
        }

        if (empty($data['estimated_cost'])) {
            $data['estimated_cost'] =
                $data['cost_ticket'] +
                $data['cost_hotel'] +
                $data['cost_daily'] +
                $data['cost_other'];
        }

        $data['need_advance'] = $request->boolean('need_advance');

        if (empty($data['currency'])) {
            $data['currency'] = 'IDR';
        }

        if (empty($data['travel_type'])) {
            $data['travel_type'] = 'domestic';
        }

        // Generate TA Number, contoh: TAR-20251126-001
        $today = now()->format('Ymd');

        // pakai created_at (kolom bawaan) untuk hitung sequence per hari
        $sequence = TravelRequest::whereDate('created_at', now()->toDateString())->count() + 1;

        $data['ta_number'] = 'TAR-' . $today . '-' . str_pad($sequence, 3, '0', STR_PAD_LEFT);

        // Default approval & reimbursement
        $data['manager_approval_status']  = 'pending';
        $data['finance_approval_status']  = 'pending';
        $data['director_approval_status'] = 'pending';
        $data['reimbursement_status']     = 'none';
        $data['settlement_type']          = 'none';

        TravelRequest::create($data);

        return redirect()
            ->route('travel-requests.index')
            ->with('success', 'Travel request has been created successfully.');
    }

    /**
     * Form reimbursement (actual expense) untuk suatu travel request.
     */
    public function reimbursementForm(TravelRequest $travelRequest)
    {
        return view('travel_requests.reimbursement', [
            'travelRequest' => $travelRequest,
        ]);
    }

    /**
     * Simpan reimbursement / actual expense.
     */
    public function reimbursementStore(Request $request, TravelRequest $travelRequest)
    {
        $data = $request->validate([
            'actual_ticket' => ['nullable', 'numeric', 'min:0'],
            'actual_hotel'  => ['nullable', 'numeric', 'min:0'],
            'actual_daily'  => ['nullable', 'numeric', 'min:0'],
            'actual_other'  => ['nullable', 'numeric', 'min:0'],
        ]);

        foreach (['actual_ticket', 'actual_hotel', 'actual_daily', 'actual_other'] as $field) {
            $data[$field] = isset($data[$field]) ? (float) $data[$field] : 0;
        }

        $actualTotal = $data['actual_ticket'] + $data['actual_hotel'] + $data['actual_daily'] + $data['actual_other'];

        $data['actual_total'] = $actualTotal;
        $data['reimbursement_status'] = 'submitted';

        // Settlement = beda antara actual vs advance
        $advance = (float) $travelRequest->advance_amount;
        $difference = $actualTotal - $advance;

        if ($difference > 0) {
            // perusahaan harus membayar ke karyawan
            $data['settlement_amount'] = $difference;
            $data['settlement_type']   = 'pay_to_employee';
        } elseif ($difference < 0) {
            // karyawan harus kembalikan ke perusahaan
            $data['settlement_amount'] = abs($difference);
            $data['settlement_type']   = 'refund_to_company';
        } else {
            $data['settlement_amount'] = 0;
            $data['settlement_type']   = 'none';
        }

        $travelRequest->update($data);

        return redirect()
            ->route('travel-requests.index')
            ->with('success', 'Reimbursement has been saved.');
    }
}
