@extends('adminlte::page')
@section('title', 'Employees')
@section('plugins.Datatables', true)
@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
    <div class="row align-items-center">
        <!-- Title takes up available space -->
        <div class="col">
            <h5 class="m-0 fw-bold text-primary">Employee Directory</h5>
        </div>
        <!-- Button aligned to the right -->
        <div class="col-auto">
                    <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i> Add Employee
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="emp-table" style="width:100%" border="1">
                    <thead class="table-dark">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Joining Date</th>
                            <th>Leave Balance</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
@stop

@push('js')

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
$(function() {
    $('#emp-table').DataTable({
        processing: true, serverSide: true, responsive: true,
        ajax: "{{ route('employees.index') }}",
        columns: [
            {data: 'name', name: 'name'},
            {data: 'email', name: 'email'},
            {data: 'joining_date', name: 'joining_date'},
            {data: 'annual_leave_balance', name: 'annual_leave_balance'},
            {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end'}
        ]
    });
});
</script>
@endpush
