@extends('adminlte::page')

@section('title', 'Employee Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="m-0 text-dark font-weight-bold">Welcome back, {{ auth()->user()->name }}!</h1>
            <p class="text-muted mb-0">Here is what's happening with your leave requests today.</p>
        </div>
    </div>
@stop

@section('content')
    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Stat Widgets (Small Boxes) -->
    <div class="row">
        <!-- Total Applied -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info shadow-sm">
                <div class="inner">
                    <h3>{{ $stats['total'] ?? 0 }}</h3>
                    <p>Total Applied</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                {{-- <a href="{{ route('leave.history') }}" class="small-box-footer">
                    View History <i class="fas fa-arrow-circle-right"></i>
                </a> --}}
            </div>
        </div>

        <!-- Approved -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success shadow-sm">
                <div class="inner">
                    <h3>{{ $stats['approved'] ?? 0 }}</h3>
                    <p>Approved Leaves</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                {{-- <a href="{{ route('leave.history') }}" class="small-box-footer">
                    View Approved <i class="fas fa-arrow-circle-right"></i>
                </a> --}}
            </div>
        </div>

        <!-- Pending -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning shadow-sm">
                <div class="inner">
                    <h3>{{ $stats['pending'] ?? 0 }}</h3>
                    <p>Pending Approval</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
                {{-- <a href="{{ route('leave.history') }}" class="small-box-footer">
                    Track Status <i class="fas fa-arrow-circle-right"></i>
                </a> --}}
            </div>
        </div>

        <!-- Rejected -->
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger shadow-sm">
                <div class="inner">
                    <h3>{{ $stats['rejected'] ?? 0 }}</h3>
                    <p>Rejected Requests</p>
                </div>
                <div class="icon">
                    <i class="fas fa-times-circle"></i>
                </div>
                {{-- <a href="{{ route('leave.history') }}" class="small-box-footer">
                    View Details <i class="fas fa-arrow-circle-right"></i>
                </a> --}}
            </div>
        </div>
    </div>

    <!-- Recent Leave Requests Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h3 class="card-title font-weight-bold text-dark">
                        <i class="fas fa-history mr-1 text-primary"></i> Recent Leave Applications
                    </h3>
                    <div class="card-tools">
                        {{-- <a href="{{ route('leave.history') }}" class="btn btn-tool btn-sm text-primary font-weight-bold">
                            View All <i class="fas fa-chevron-right ml-1"></i>
                        </a> --}}
                    </div>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover table-valign-middle mb-0" id="recent-leaves-table">
                        <thead class="bg-light">
                            <tr>
                                <th class="pl-4">Leave Type</th>
                                <th>Duration</th>
                                <th>Days</th>
                                <th>Reason</th>
                                <th>Applied On</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLeaves ?? [] as $leave)
                                <tr>
                                    <td class="pl-4 font-weight-bold text-dark">
                                        {{ ucfirst($leave->leave_type) }}
                                    </td>
                                    <td>
                                        <span class="text-muted small">
                                            {{ \Carbon\Carbon::parse($leave->start_date)->format('M d, Y') }} —
                                            {{ \Carbon\Carbon::parse($leave->end_date)->format('M d, Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-light border px-2 py-1">
                                            {{ \Carbon\Carbon::parse($leave->start_date)->diffInDays(\Carbon\Carbon::parse($leave->end_date)) + 1 }} Day(s)
                                        </span>
                                    </td>
                                    <td>
                                        <span class="d-inline-block text-truncate text-muted" style="max-width: 200px;" title="{{ $leave->reason }}">
                                            {{ $leave->reason ?: 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="text-muted small">
                                        {{ $leave->created_at->format('M d, Y') }}
                                    </td>
                                    <td>
                                        @if($leave->status === 'Approved')
                                            <span class="badge badge-success px-2 py-1"><i class="fas fa-check mr-1"></i> Approved</span>
                                        @elseif($leave->status === 'Rejected')
                                            <span class="badge badge-danger px-2 py-1"><i class="fas fa-times mr-1"></i> Rejected</span>
                                        @else
                                            <span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-clock mr-1"></i> Pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="fas fa-folder-open fa-3x mb-3 d-block text-light"></i>
                                        You haven't applied for any leaves yet.
                                        <a href="{{ route('employee.leave-requests.create') }}" class="text-primary font-weight-bold ml-1">Apply now</a>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        /* Custom UI enhancements for AdminLTE */
        .small-box {
            border-radius: 0.5rem;
            overflow: hidden;
            transition: transform 0.2s ease-in-out;
        }
        .small-box:hover {
            transform: translateY(-3px);
        }
        .card {
            border-radius: 0.5rem;
        }
        .table th {
            border-top: none;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            color: #6c757d;
        }
        .badge {
            font-size: 0.8rem;
            font-weight: 500;
        }
    </style>
@stop

@section('js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Auto-dismiss alert messages after 4 seconds
            setTimeout(function() {
                let alertNode = document.querySelector('.alert-dismissible');
                if (alertNode) {
                    let alert = new bootstrap.Alert(alertNode);
                    alert.close();
                }
            }, 4000);

            // Add console log or initialize simple tooltips if needed
            console.log("Employee Dashboard Loaded Successfully.");
        });
    </script>
@stop
