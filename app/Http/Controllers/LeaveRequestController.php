<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = LeaveRequest::with(['employee', 'leaveType'])->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('employee_name', function($row){
                    return $row->employee ? $row->employee->name : 'N/A';
                })
                ->addColumn('leave_type', function($row){
                    return $row->leaveType ? $row->leaveType->name : 'N/A';
                })
                ->addColumn('action', function($row){
                    return '
                    <a href="'.route('employee.leave-requests.edit', $row->id).'" class="btn btn-sm btn-primary">Edit</a>
                    <form action="'.route('employee.leave-requests.destroy', $row->id).'" method="POST" onsubmit="return confirm(\'Are you sure?\');">
                        '.csrf_field().'
                        '.method_field('DELETE').'
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                    ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('employee.leave-requests.index');
    }

    public function create()
    {
        $leaveTypes = LeaveType::all();
        $employees = Employee::all();
        return view('employee.leave-requests.create', compact('leaveTypes', 'employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id'   => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'from_date'     => 'required|date|after_or_equal:today',
            'to_date'       => 'required|date|after_or_equal:from_date',
            'reason'        => 'required|string|max:500',
        ]);

        // 1. Calculate Days (Include end date by adding 1)
        $startDate = \Carbon\Carbon::parse($request->from_date);
        $endDate = \Carbon\Carbon::parse($request->to_date);
        $requestedDays = $startDate->diffInDays($endDate) + 1;

        // 2. Check Balance
        $employee = \App\Models\Employee::findOrFail($request->employee_id);
        if ($requestedDays > $employee->annual_leave_balance) {
            return back()->withErrors(['error' => 'Insufficient leave balance.']);
        }

        // 3. Check Overlap
        $overlap = \App\Models\LeaveRequest::where('employee_id', $request->employee_id)
            ->where('status', '!=', 'rejected')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('from_date', [$startDate, $endDate])
                    ->orWhereBetween('to_date', [$startDate, $endDate]);
            })->exists();

        if ($overlap) {
            return back()->withErrors(['error' => 'Overlapping leave request detected.']);
        }

        // 4. Save
        \App\Models\LeaveRequest::create($request->all() + ['status' => 'pending']);

        return redirect()->route('employee.leave-requests.index')->with('success', 'Applied successfully.');
    }

    public function edit($id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);
        $leaveTypes = LeaveType::all();
        $employees = Employee::all();

        // Ensure you are using the correct view path
        return view('employee.leave-requests.edit', compact('leaveRequest', 'leaveTypes', 'employees'));
    }

    public function update(Request $request, $id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);

        $request->validate([
            'employee_id'   => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'from_date'     => 'required|date|after_or_equal:today',
            'to_date'       => 'required|date|after_or_equal:from_date',
            'reason'        => 'required|string|max:500',
        ]);

        $leaveRequest->update($request->all());

        return redirect()->route('employee.leave-requests.index')
            ->with('success', 'Leave request updated successfully.');
    }

    public function destroy($id)
    {
        LeaveRequest::findOrFail($id)->delete();
        return redirect()->route('employee.leave-requests.index')
            ->with('success', 'Leave request deleted successfully.');
    }
}
