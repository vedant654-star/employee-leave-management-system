<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\LeaveRequest;
use App\Models\Employee;
use App\Models\LeaveType;

class ViewServiceProvider extends ServiceProvider
{
    public function boot()
    {

    View::composer('admin.dashboard', function ($view) {

            // 1. Logic for Employees On Leave Today
            $onLeaveQuery = LeaveRequest::where('status', 'approved')
                                ->where('from_date', '<=', now())
                                ->where('to_date', '>=', now());

            // 2. Logic for Low Balance Alert (Balance less than 3)
            $lowBalanceQuery = Employee::where('annual_leave_balance', '<', 3);

            $view->with([
                'totalEmployees'  => Employee::count(),
                'pendingRequests' => LeaveRequest::where('status', 'pending')->count(),
                'approvedLeaves'  => LeaveRequest::where('status', 'approved')->count(),
                'rejectedLeaves'  => LeaveRequest::where('status', 'rejected')->count(),

                // Count of employees on leave
                'onLeaveTodayCount' => $onLeaveQuery->count(),
                // All details of employees on leave (assumes 'employee' relationship exists)
                'employeesOnLeave'  => $onLeaveQuery->with('employee')->get(),

                // Count of employees with low balance
                'lowBalanceAlertCount' => $lowBalanceQuery->count(),

                'employees'       => Employee::all(),
                'leaveTypes'      => LeaveType::all(),
            ]);
        });

        // This makes these variables available in the manager.dashboard view
        View::composer('manager.dashboard', function ($view) {
            $view->with('pendingCount', LeaveRequest::where('status', 'pending')->count());
            $view->with('totalEmployees', Employee::count());
        });
    }
}
