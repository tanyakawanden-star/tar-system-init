<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    /**
     * List expense untuk 1 travel request.
     */
    public function index($travel_request_id)
    {
        // TODO: ambil data expenses berdasarkan travel_request_id
        // $expenses = Expense::where('travel_request_id', $travel_request_id)->get();

        return view('expenses.index', [
            'travel_request_id' => $travel_request_id,
            // 'expenses' => $expenses,
        ]);
    }

    /**
     * Simpan expense baru.
     */
    public function store(Request $request, $travel_request_id)
    {
        // TODO: validasi & simpan ke database
        // $validated = $request->validate([...]);
        // $validated['travel_request_id'] = $travel_request_id;
        // Expense::create($validated);

        return redirect()
            ->route('travel-requests.expenses.index', $travel_request_id)
            ->with('success', 'Expense added (dummy).');
    }

    /**
     * Preview reimbursement sebelum final submit.
     */
    public function preview($travel_request_id)
    {
        // TODO: ambil data travel request + expenses
        return view('expenses.preview', [
            'travel_request_id' => $travel_request_id,
        ]);
    }
}
