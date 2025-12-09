<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Approval;
use App\Models\TravelRequest;

class ApprovalController extends Controller
{
    public function index()
    {
        // list approvals assigned to this user (simplified)
        $approvals = Approval::where('approver_id', auth()->id())
                        ->with('travelRequest')->latest()->paginate(20);

        return view('approvals.index', compact('approvals'));
    }

    public function approve(Approval $approval)
    {
        // permission checks omitted for brevity
        $approval->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        // update travel request status if final approver
        $tr = $approval->travelRequest;
        $tr->update(['status' => 'approved']);

        return redirect()->route('approvals.index')->with('status','Approved.');
    }

    public function reject(Approval $approval)
    {
        $approval->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejected_by' => auth()->id(),
        ]);

        $approval->travelRequest->update(['status' => 'rejected']);

        return redirect()->route('approvals.index')->with('status','Rejected.');
    }
}
