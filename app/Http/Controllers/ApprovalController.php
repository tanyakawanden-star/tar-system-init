<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    /**
     * Approve travel request.
     */
    public function approve($approval_id, Request $request)
    {
        // TODO: cari record approval / travel request dan set status = approved
        // contoh: $approval = Approval::findOrFail($approval_id); ...

        return back()->with('success', 'Travel request approved (dummy).');
    }

    /**
     * Reject travel request.
     */
    public function reject($approval_id, Request $request)
    {
        // TODO: set status = rejected + simpan alasan bila ada
        return back()->with('success', 'Travel request rejected (dummy).');
    }
}
