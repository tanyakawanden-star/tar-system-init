<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TravelRequest;

class TravelRequestController extends Controller
{
    public function index()
    {
        $items = TravelRequest::where('user_id', auth()->id())
                    ->latest()->paginate(12);

        return view('travel-requests.index', compact('items'));
    }

    public function create()
    {
        return view('travel-requests.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'purpose' => 'nullable|string',
        ]);

        $data['user_id'] = auth()->id();
        $data['status'] = 'pending';

        $tr = TravelRequest::create($data);

        return redirect()->route('travel-requests.show', $tr)->with('status', 'Travel request created.');
    }

    public function show(TravelRequest $travel_request)
    {
        return view('travel-requests.show', ['item' => $travel_request]);
    }

    public function edit(TravelRequest $travel_request)
    {
        // only owner can edit
        $this->authorize('update', $travel_request);

        return view('travel-requests.edit', ['item' => $travel_request]);
    }

    public function update(Request $request, TravelRequest $travel_request)
    {
        $this->authorize('update', $travel_request);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'purpose' => 'nullable|string',
        ]);

        $travel_request->update($data);

        return redirect()->route('travel-requests.show', $travel_request)
                         ->with('status', 'Travel request updated.');
    }

    public function destroy(TravelRequest $travel_request)
    {
        $this->authorize('delete', $travel_request);

        $travel_request->delete();

        return redirect()->route('travel-requests.index')->with('status','Deleted.');
    }

    public function generatePdf(TravelRequest $travel_request)
    {
        // stub: produce a PDF using a package like barryvdh/laravel-dompdf
        // return view('travel-requests.pdf', compact('travel_request'));
        return redirect()->back()->with('status','PDF generation not implemented (stub).');
    }
}
