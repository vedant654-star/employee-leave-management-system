<?php


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class LeaveApiController extends Controller
{
    public function index(Request $request)
    {

    $query = LeaveRequest::with(['employee:id,name', 'leaveType:id,name']);

    // If a 'status' parameter is passed (e.g., ?status=pending), filter by it
    if ($request->has('status')) {
        $query->where('status', $request->status);
    }

    $leaves = $query->get();

        // 2. Format the data explicitly
        $data = $query->map(function ($leave) {
            return [
                'id'         => $leave->id,
                'employee'   => $leave->employee ? $leave->employee->name : 'N/A',
                'leave_type' => $leave->leaveType ? $leave->leaveType->name : 'N/A',
                'total_days' => $leave->total_leave_days, // Assuming the Accessor is still in your model
                'status'     => $leave->status,
            ];
        });

        // 3. Return as a clean JSON array
        return response()->json([
            'success' => true,
            'data'    => $data
        ]);
    }
}
