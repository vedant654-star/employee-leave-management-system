@extends('adminlte::page')
@section('content')
<div class="container-fluid py-5">
    <form action="{{ route('leave-types.store') }}" method="POST" class="card p-4">
    @csrf
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Max Days</label>
        <input type="number" name="max_days" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Save</button>
</form>
</div>
@stop
