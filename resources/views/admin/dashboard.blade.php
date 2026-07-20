@extends('adminlte::page')

@section('title', 'Admin Portal | Executive Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 py-2 border-bottom">
        <div>
            <h1 class="m-0 text-dark fw-bold"><i class="fas fa-layer-group me-2 text-primary"></i>Admin Portal</h1>
            <p class="text-muted small mb-0">Live workforce metrics and dynamic management workspace</p>
        </div>
    </div>
@stop

@section('content')
    <!-- ========================================================= -->
    <!-- 1. EXECUTIVE SUMMARY METRICS (5 CARDS)                    -->
    <!-- ========================================================= -->
    <div class="row g-3 pt-2">
        <!-- Total Employees -->
        <div class="col-12 col-sm-6 col-md-4 col-lg">
            <div class="info-box bg-white shadow-sm rounded-3 border-0 h-100">
                <span class="info-box-icon bg-primary text-white rounded-start"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted small fw-semibold text-uppercase">Total Employees</span>
                    <span class="info-box-number text-dark h3 mb-0 fw-bold">{{ $totalEmployees ?? '148' }}</span>
                </div>
            </div>
        </div>

        <!-- Pending Requests -->
        <div class="col-12 col-sm-6 col-md-4 col-lg">
            <div class="info-box bg-white shadow-sm rounded-3 border-0 h-100">
                <span class="info-box-icon bg-warning text-white rounded-start"><i class="fas fa-clock"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted small fw-semibold text-uppercase">Pending</span>
                    <span class="info-box-number text-dark h3 mb-0 fw-bold">{{ $pendingRequests ?? '12' }}</span>
                </div>
            </div>
        </div>

        <!-- Approved Leaves -->
        <div class="col-12 col-sm-6 col-md-4 col-lg">
            <div class="info-box bg-white shadow-sm rounded-3 border-0 h-100">
                <span class="info-box-icon bg-success text-white rounded-start"><i class="fas fa-check-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted small fw-semibold text-uppercase">Approved</span>
                    <span class="info-box-number text-dark h3 mb-0 fw-bold">{{ $approvedLeaves ?? '85' }}</span>
                </div>
            </div>
        </div>

        <!-- Rejected Leaves -->
        <div class="col-12 col-sm-6 col-md-6 col-lg">
            <div class="info-box bg-white shadow-sm rounded-3 border-0 h-100">
                <span class="info-box-icon bg-danger text-white rounded-start"><i class="fas fa-times-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted small fw-semibold text-uppercase">Rejected</span>
                    <span class="info-box-number text-dark h3 mb-0 fw-bold">{{ $rejectedLeaves ?? '6' }}</span>
                </div>
            </div>
        </div>

        <!-- On Leave Today -->
        <div class="col-12 col-sm-12 col-md-6 col-lg">
            <div class="info-box bg-white shadow-sm rounded-3 border-0 h-100">
                <span class="info-box-icon bg-info text-white rounded-start"><i class="fas fa-user-clock"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text text-muted small fw-semibold text-uppercase">On Leave Today</span>
                    <span class="info-box-number text-dark h3 mb-0 fw-bold">{{ $onLeaveToday ?? '5' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- 2. INTERACTIVE FILTER & MANAGEMENT WORKSPACE              -->
    <!-- ========================================================= -->
    <div class="card card-outline card-primary shadow-sm rounded-3 border-0 mt-4">
      <!-- UPDATED CARD HEADER -->
<div class="card-header bg-white p-3 border-bottom d-flex align-items-center flex-wrap">
    <!-- Filter Navigation Pills (auto margin right moves search bar to end) -->
    <ul class="nav nav-pills workspace-filter-pills ms-auto" id="adminWorkspaceTab" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active fw-semibold small px-4 py-2" id="filter-overview-tab" data-toggle="pill" href="#filter-overview" role="tab" aria-selected="true">
                <i class="fas fa-chart-line me-1"></i> System Overview
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link fw-semibold small px-4 py-2" id="filter-employees-tab" data-toggle="pill" href="#filter-employees" role="tab" aria-selected="false">
                <i class="fas fa-users me-1"></i> Employee Directory
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link fw-semibold small px-4 py-2" id="filter-leavetypes-tab" data-toggle="pill" href="#filter-leavetypes" role="tab" aria-selected="false">
                <i class="fas fa-tags me-1"></i> Leave Policy Types
            </a>
        </li>
    </ul>

    <!-- Dynamic Search Bar -->
    <div class="ms-3">
        <div class="input-group input-group-sm" style="width: 250px;">
            <span class="input-group-text bg-light border-end-0"><i class="fas fa-filter text-muted"></i></span>
            <input type="text" id="liveTableSearch" class="form-control border-start-0 bg-light" placeholder="Filter active view...">
        </div>
    </div>
</div>

        <!-- Filter Tab Content Area -->
        <div class="card-body p-0">
            <div class="tab-content" id="adminWorkspaceTabContent">

                <!-- TAB 1: EXECUTIVE OVERVIEW -->
                <div class="tab-pane fade show active p-4" id="filter-overview" role="tabpanel">
                    <div class="row g-4">
                        <div class="col-12 col-md-6">
                            <div class="p-3 border rounded-3 bg-light">
                                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-user-clock text-info me-2"></i>Currently On Leave Today</h6>
                                <span class="info-box-number">{{ $onLeaveTodayCount ?? 0 }}</span>
                                    <!-- The List of Details -->
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>From</th>
                                                <th>To</th>
                                                <th>Total Leave Days</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($employeesOnLeave as $leave)
                                                <tr>
                                                    <td>{{ $leave->employee->name ?? 'N/A' }}</td>
                                                    <td>{{ $leave->employee->email ?? 'N/A' }}</td>
                                                    <td>{{ $leave->from_date }}</td>
                                                    <td>{{ $leave->to_date }}</td>
                                                    <td>{{ $leave->total_leave_days }} days</td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="4">No employees on leave today.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="p-3 border rounded-3 bg-light">
                                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-exclamation-triangle text-warning me-2"></i>Low Balance Alerts (≤ 5 Days)</h6>
                                @if(($lowBalanceAlertCount ?? 0) > 0)
                                    <div class="alert alert-warning">
                                        <strong>Low Balance Alert:</strong> {{ $lowBalanceAlertCount }} employee(s) have less than 3 days remaining.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: EMPLOYEE DIRECTORY FILTER -->
                <div class="tab-pane fade" id="filter-employees" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle mb-0 text-nowrap searchable-table" id="employeesTable">
                            <thead class="bg-light text-muted small text-uppercase">
                                <tr>
                                    <th class="ps-4">Name</th>
                                    <th>Email Address</th>
                                    <th>Joining Date</th>
                                    <th class="text-center">Annual Leave Balance</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($employees ?? [] as $employee)
                                    <tr>
                                        <td class="ps-4"><span class="fw-bold text-dark">{{ $employee->name }}</span></td>
                                        <td><span class="text-muted">{{ $employee->email }}</span></td>
                                        <td><span class="text-dark">{{ \Carbon\Carbon::parse($employee->joining_date)->format('M d, Y') }}</span></td>
                                        <td class="text-center">
                                            <span class="badge {{ $employee->annual_leave_balance <= 5 ? 'bg-danger-subtle text-danger border-danger-subtle' : 'bg-success-subtle text-success border-success-subtle' }} border rounded-pill px-3 py-1 fw-bold">
                                                {{ $employee->annual_leave_balance }} Days
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-outline-info btn-sm rounded me-1" title="Edit Employee"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-outline-danger btn-sm rounded btn-delete" data-id="{{ $employee->id }}" title="Delete Employee"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                @empty
                                    <!-- Fallback Data for UI Preview -->
                                    <tr>
                                        <td class="ps-4"><span class="fw-bold text-dark">Jane Smith</span></td>
                                        <td><span class="text-muted">jane@company.com</span></td>
                                        <td><span class="text-dark">Jan 15, 2024</span></td>
                                        <td class="text-center"><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 fw-bold">18 Days</span></td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-outline-info btn-sm rounded me-1"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-outline-danger btn-sm rounded btn-delete"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="ps-4"><span class="fw-bold text-dark">Mark Davis</span></td>
                                        <td><span class="text-muted">mark@company.com</span></td>
                                        <td><span class="text-dark">Nov 01, 2023</span></td>
                                        <td class="text-center"><span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 fw-bold">14 Days</span></td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-outline-info btn-sm rounded me-1"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-outline-danger btn-sm rounded btn-delete"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="ps-4"><span class="fw-bold text-dark">Sarah Jenkins</span></td>
                                        <td><span class="text-muted">sarah@company.com</span></td>
                                        <td><span class="text-dark">Mar 20, 2022</span></td>
                                        <td class="text-center"><span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1 fw-bold">3 Days</span></td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-outline-info btn-sm rounded me-1"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-outline-danger btn-sm rounded btn-delete"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB 3: LEAVE POLICY TYPES FILTER -->
                <div class="tab-pane fade" id="filter-leavetypes" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-nowrap searchable-table" id="leaveTypesTable">
                            <thead class="bg-light text-muted small text-uppercase">
                                <tr>
                                    <th class="ps-4" style="width: 80px;">ID</th>
                                    <th>Policy Name</th>
                                    <th class="text-center">Max Annual Days Allowed</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($leaveTypes ?? [] as $type)
                                    <tr>
                                        <td class="ps-4"><span class="text-muted fw-bold">#{{ $type->id }}</span></td>
                                        <td><span class="fw-bold text-dark">{{ $type->name }}</span></td>
                                        <td class="text-center"><span class="badge bg-light text-dark border px-3 py-2 fw-semibold">{{ $type->max_days }} Days</span></td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-link text-info p-0 me-3" title="Edit"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-sm btn-link text-danger p-0 btn-delete" title="Delete"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                @empty
                                    <!-- Fallback Data for UI Preview -->
                                    <tr>
                                        <td class="ps-4"><span class="text-muted fw-bold">#1</span></td>
                                        <td><span class="fw-bold text-dark">Annual Leave</span></td>
                                        <td class="text-center"><span class="badge bg-light text-dark border px-3 py-2 fw-semibold">20 Days</span></td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-link text-info p-0 me-3"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-sm btn-link text-danger p-0 btn-delete"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="ps-4"><span class="text-muted fw-bold">#2</span></td>
                                        <td><span class="fw-bold text-dark">Sick Leave</span></td>
                                        <td class="text-center"><span class="badge bg-light text-dark border px-3 py-2 fw-semibold">10 Days</span></td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-link text-info p-0 me-3"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-sm btn-link text-danger p-0 btn-delete"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="ps-4"><span class="text-muted fw-bold">#3</span></td>
                                        <td><span class="fw-bold text-dark">Casual Leave</span></td>
                                        <td class="text-center"><span class="badge bg-light text-dark border px-3 py-2 fw-semibold">7 Days</span></td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-link text-info p-0 me-3"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-sm btn-link text-danger p-0 btn-delete"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="ps-4"><span class="text-muted fw-bold">#4</span></td>
                                        <td><span class="fw-bold text-dark">Maternity / Paternity</span></td>
                                        <td class="text-center"><span class="badge bg-light text-dark border px-3 py-2 fw-semibold">90 Days</span></td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-link text-info p-0 me-3"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-sm btn-link text-danger p-0 btn-delete"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- MODALS (ADD EMPLOYEE & LEAVE TYPE)                        -->
    <!-- ========================================================= -->

    <!-- Add Employee Modal -->
    <div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3 shadow border-0">
                <div class="modal-header bg-primary text-white border-0 py-3">
                    <h5 class="modal-title fw-bold"><i class="fas fa-user-plus me-2"></i>Add New Employee</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="#" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="form-group mb-3">
                            <label class="form-label fw-semibold small text-muted">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. John Doe" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label fw-semibold small text-muted">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" placeholder="e.g. john@company.com" required>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-semibold small text-muted">Joining Date <span class="text-danger">*</span></label>
                                    <input type="date" name="joining_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="form-label fw-semibold small text-muted">Annual Balance <span class="text-danger">*</span></label>
                                    <input type="number" name="annual_leave_balance" class="form-control" value="20" min="0" max="365" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 py-2">
                        <button type="button" class="btn btn-light btn-sm px-3" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm px-4 fw-semibold">Save Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Leave Type Modal -->
    <div class="modal fade" id="addLeaveTypeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content rounded-3 shadow border-0">
                <div class="modal-header bg-success text-white border-0 py-3">
                    <h5 class="modal-title fw-bold"><i class="fas fa-tag me-2"></i>New Policy Type</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="#" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="form-group mb-3">
                            <label class="form-label fw-semibold small text-muted">Policy Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Study Leave" required>
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label fw-semibold small text-muted">Max Annual Days <span class="text-danger">*</span></label>
                            <input type="number" name="max_days" class="form-control" placeholder="e.g. 15" min="1" max="365" required>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0 py-2">
                        <button type="button" class="btn btn-light btn-sm px-3" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success btn-sm px-4 fw-semibold">Save Policy</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        /* Smooth UI transitions & Modern styling for AdminLTE */
        .info-box {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .info-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.08)!important;
        }
        .info-box-icon {
            width: 70px;
            font-size: 1.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* Custom Pill Navigation Styling */
        .workspace-filter-pills .nav-link {
            color: #6c757d;
            border-radius: 50rem;
            transition: all 0.2s ease;
        }
        .workspace-filter-pills .nav-link:hover {
            background-color: #f8f9fa;
            color: #0d6efd;
        }
        .workspace-filter-pills .nav-link.active {
            background-color: #0d6efd;
            color: #ffffff !important;
            box-shadow: 0 2px 4px rgba(13, 110, 253, 0.25);
        }
        /* Bootstrap 5 compatibility fallbacks for table badges */
        .bg-success-subtle { background-color: #d1e7dd !important; color: #0f5132 !important; }
        .bg-primary-subtle { background-color: #cfe2ff !important; color: #084298 !important; }
        .bg-danger-subtle { background-color: #f8d7da !important; color: #842029 !important; }
        .border-success-subtle { border-color: #badbcc !important; }
        .border-primary-subtle { border-color: #b6d4fe !important; }
        .border-danger-subtle { border-color: #f5c2c7 !important; }
    </style>
@stop

@section('js')
    <script>
        $(document).ready(function() {
            // Live table search filtering across the active tab
            $("#liveTableSearch").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                var activeTab = $(".tab-pane.active").attr("id");

                $("#" + activeTab + " .searchable-table tbody tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });

            // Clear search bar when changing tabs
            $('a[data-toggle="pill"]').on('shown.bs.tab', function (e) {
                $("#liveTableSearch").val('').trigger('keyup');
                // Focus search input slightly if entering a table tab
                if ($(e.target).attr('href') !== '#filter-overview') {
                    $("#liveTableSearch").attr('placeholder', 'Search ' + $(e.target).text().trim() + '...');
                } else {
                    $("#liveTableSearch").attr('placeholder', 'Filter active view...');
                }
            });

            // Interactive Delete Confirmation
            $('.btn-delete').on('click', function(e) {
                e.preventDefault();
                if (confirm('Are you sure you want to permanently delete this record?')) {
                    $(this).closest('tr').fadeOut(300, function() {
                        $(this).remove();
                    });
                }
            });
        });
    </script>
@stop
