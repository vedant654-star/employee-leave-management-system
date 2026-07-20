<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class ManagerLeaveController extends Controller
{
    public function index()
    {
        // Fetch only pending requests
        $pendingRequests = LeaveRequest::with(['employee', 'leaveType'])
                            ->where('status', 'pending')
                            ->get();
        return view('manager.leave-requests.index', compact('pendingRequests'));
    }

    public function update(Request $request, $id)
    {
        $leave = LeaveRequest::findOrFail($id);

        if ($request->status == 'approved') {
            $days = \Carbon\Carbon::parse($leave->from_date)->diffInDays($leave->to_date) + 1;

            // Check balance before approving
            if ($days > $leave->employee->annual_leave_balance) {
                return back()->withErrors(['error' => 'Approval denied: Insufficient leave balance.']);
            }

            // Deduct balance
            $leave->employee->decrement('annual_leave_balance', $days);
        }

        $leave->update(['status' => $request->status]);

        return back()->with('success', 'Request has been ' . $request->status . '.');
    }
}
