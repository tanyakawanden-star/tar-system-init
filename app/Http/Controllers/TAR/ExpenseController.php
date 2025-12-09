<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TravelRequest;
use App\Models\Expense;

class ExpenseController extends Controller
{
    public function index(TravelRequest $travel_request)
    {
        $this->authorize('view', $travel_request);

        $expenses = $travel_request->expenses()->latest()->get();

        return view('expenses.index', compact('travel_request','expenses'));
    }

    public function create(TravelRequest $travel_request)
    {
        $this->authorize('update', $travel_request);

        return view('expenses.create', compact('travel_request'));
    }

    public function store(Request $request, TravelRequest $travel_request)
    {
        $this->authorize('update', $travel_request);

        $data = $request->validate([
            'date' => 'required|date',
            'amount' => 'required|numeric|min:0',
            'category' => 'required|string|max:128',
            'note' => 'nullable|string',
        ]);

        $data['travel_request_id'] = $travel_request->id;
        $expense = Expense::create($data);

        return redirect()->route('travel-requests.expenses.index', $travel_request)
                         ->with('status','Expense added.');
    }
}
