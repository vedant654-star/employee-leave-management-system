@extends('adminlte::page')

@section('title', 'Manager Dashboard')

@section('content_header')
    <h1 class="font-weight-bold">Leave Requests Approval</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-hover table-bordered" id="manager-leave-table">
                <thead class="bg-light">
                    <tr>
                        <th>Employee</th>
                        <th>Leave Type</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Days</th>
                        <th>Reason</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingRequests as $req)
                    <tr>
                        <td>{{ $req->employee->name }}</td>
                        <td>{{ $req->leaveType->name }}</td>
                        <td>{{ $req->from_date }}</td>
                        <td>{{ $req->to_date }}</td>
                        <td>{{ \Carbon\Carbon::parse($req->from_date)->diffInDays($req->to_date) + 1 }}</td>
                        <td>{{ $req->reason }}</td>
                        <td>
                            <form action="{{ route('manager.leave-requests.update', $req->id) }}" method="POST">
                                @csrf @method('PUT')
                                <button type="submit" name="status" value="approved" class="btn btn-sm btn-success">Approve</button>
                                <button type="submit" name="status" value="rejected" class="btn btn-sm btn-danger">Reject</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@stop

@section('js')
<script>
    $(document).ready(function() {
        $('#manager-leave-table').DataTable({
            "responsive": true,
            "autoWidth": false
        });
    });
</script>
@stop
