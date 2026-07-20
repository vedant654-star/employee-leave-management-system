<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Employee::query();
            return DataTables::of($data)
                ->addColumn('action', function($row){
                    return '<a href="'.route('employees.edit', $row->id).'" class="btn btn-sm btn-info">Edit</a>
                            <form action="'.route('employees.destroy', $row->id).'" method="POST" class="d-inline">
                                '.csrf_field().method_field('DELETE').'
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Delete?\')">Delete</button>
                            </form>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('employees.index');
    }

    public function create() { return view('employees.create'); }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required', 'email' => 'required|email|unique:employees', 'joining_date' => 'required|date', 'annual_leave_balance' => 'required|numeric']);
        Employee::create($request->all());
        return redirect()->route('employees.index')->with('success', 'Employee added!');
    }

    public function edit(Employee $employee) { return view('employees.edit', compact('employee')); }

    public function update(Request $request, Employee $employee)
    {
        $request->validate(['name' => 'required', 'email' => 'required|email|unique:employees,email,'.$employee->id, 'joining_date' => 'required|date', 'annual_leave_balance' => 'required|numeric']);
        $employee->update($request->all());
        return redirect()->route('employees.index')->with('success', 'Employee updated!');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Employee deleted!');
    }
}
