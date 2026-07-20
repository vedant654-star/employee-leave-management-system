@extends('adminlte::page')
@section('title', 'Edit Employee')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark">
                    <h5 class="m-0 fw-bold"><i class="fas fa-edit me-2"></i>Edit Employee Details</h5>
                </div>

                <form action="{{ route('employees.update', $employee->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        {{-- Name Field --}}
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $employee->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Email Field --}}
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $employee->email) }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            {{-- Joining Date Field --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Joining Date</label>
                                <input type="date" name="joining_date" class="form-control @error('joining_date') is-invalid @enderror"
                                       value="{{ old('joining_date', $employee->joining_date) }}" required>
                                @error('joining_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Leave Balance Field --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Annual Leave Balance</label>
                                <input type="number" name="annual_leave_balance" class="form-control @error('annual_leave_balance') is-invalid @enderror"
                                       value="{{ old('annual_leave_balance', $employee->annual_leave_balance) }}" required>
                                @error('annual_leave_balance') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-light text-end">
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-warning px-4">Update Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@stop
