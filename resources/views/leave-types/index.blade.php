@extends('adminlte::page')
@section('title', 'Leave Types')
@section('plugins.Datatables', true)
@section('content')
<div class="container-fluid py-5">
    <div class="card p-4">
    <div class="d-flex justify-content-between mb-3">
        <h5>Leave Types</h5>
        <a href="{{ route('leave-types.create') }}" class="btn btn-primary">Add New</a>
    </div>
    <table class="table" id="lt-table" style="width:100%">
        <thead><tr><th>Name</th><th>Max Days</th><th>Action</th></tr></thead>
    </table>
</div>
</div>
@stop
@section('js')
<script>
$('#lt-table').DataTable({
    processing: true, serverSide: true,
    ajax: "{!! route('leave-types.index') !!}",
    columns: [
        {data: 'name', name: 'name'},
        {data: 'max_days', name: 'max_days'},
        {data: 'action', name: 'action', orderable: false, searchable: false}
    ]
});
</script>
@stop
