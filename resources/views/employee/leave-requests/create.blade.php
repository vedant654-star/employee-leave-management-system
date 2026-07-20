@extends('adminlte::page')

@section('title', 'Apply for Leave')

@section('content')
 <div class="container-fluid py-5">
      <div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('employee.leave-requests.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Employee</label>
                <select name="employee_id" class="form-control" required>
                    <option value="">Select Employee</option>
                    @foreach($employees as $employee)
                        <!-- Change the text between the > and < to $employee->name -->
                        <option value="{{ $employee->id }}">
                            {{ $employee->name }} (Balance: {{ $employee->annual_leave_balance }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Leave Type</label>
                <select name="leave_type_id" class="form-control" required>
                    <option value="">Select Leave Type</option>
                    @foreach($leaveTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label>From Date</label>
                    <input type="date" name="from_date" class="form-control" required>
                </div>
                <div class="col-md-6 form-group">
                    <label>To Date</label>
                    <input type="date" name="to_date" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label>Reason</label>
                <textarea name="reason" class="form-control" rows="3" required></textarea>
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="pending" selected>Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Submit Application</button>
        </form>
    </div>
</div>
 </div>
@stop
