<?php

namespace App\Http\Controllers;

use App\Models\LeaveType;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class LeaveTypeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = LeaveType::query();
            return DataTables::of($data)
                ->addColumn('action', function($row){
                    return '<a href="'.route('leave-types.edit', $row->id).'" class="btn btn-sm btn-info">Edit</a>
                            <form action="'.route('leave-types.destroy', $row->id).'" method="POST" class="d-inline">
                                '.csrf_field().method_field('DELETE').'
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Delete?\')">Delete</button>
                            </form>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('leave-types.index');
    }

    public function create() { return view('leave-types.create'); }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required', 'max_days' => 'required|numeric']);
        LeaveType::create($request->all());
        return redirect()->route('leave-types.index')->with('success', 'Leave Type added!');
    }

    public function edit(LeaveType $leaveType) { return view('leave-types.edit', compact('leaveType')); }

    public function update(Request $request, LeaveType $leaveType)
    {
        $request->validate(['name' => 'required', 'max_days' => 'required|numeric']);
        $leaveType->update($request->all());
        return redirect()->route('leave-types.index')->with('success', 'Leave Type updated!');
    }

    public function destroy(LeaveType $leaveType)
    {
        $leaveType->delete();
        return redirect()->route('leave-types.index')->with('success', 'Leave Type deleted!');
    }
}
