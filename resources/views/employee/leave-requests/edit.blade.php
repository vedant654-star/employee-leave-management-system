@extends('adminlte::page')

@section('title', 'Edit Leave Request')

@section('content')
<div class="container-fluid py-5">
    <div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('employee.leave-requests.update', $leaveRequest->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Employee</label>
                <select name="employee_id" class="form-control" required>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" @selected($leaveRequest->employee_id == $employee->id)>
                            {{ $employee->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Leave Type</label>
                <select name="leave_type_id" class="form-control" required>
                    @foreach($leaveTypes as $type)
                        <option value="{{ $type->id }}" @selected($leaveRequest->leave_type_id == $type->id)>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label>From Date</label>
                    <input type="date" name="from_date" class="form-control" value="{{ $leaveRequest->from_date }}" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>To Date</label>
                    <input type="date" name="to_date" class="form-control" value="{{ $leaveRequest->to_date }}" required>
                </div>
            </div>

            <div class="form-group">
                <label>Reason</label>
                <textarea name="reason" class="form-control" rows="3" required>{{ $leaveRequest->reason }}</textarea>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="pending" @selected($leaveRequest->status == 'pending')>Pending</option>
                    <option value="approved" @selected($leaveRequest->status == 'approved')>Approved</option>
                    <option value="rejected" @selected($leaveRequest->status == 'rejected')>Rejected</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Update Application</button>
            <a href="{{ route('employee.leave-requests.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
</div>
@stop
