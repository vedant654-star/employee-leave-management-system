<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class LeaveRequest extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'from_date',
        'to_date',
        'reason',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'from_date' => 'date',
        'to_date' => 'date',
    ];

    /**
     * Get the leave type associated with this request.
     */
    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }

    /**
     * Get the employee (user) who submitted the request.
     */
       public function employee()
       {
       return $this->belongsTo(\App\Models\Employee::class, 'employee_id');
       }

    /**
     * HelperAccessor: Calculate the total requested days.
     * Usage in Blade: {{ $leaveRequest->total_days }}
     */
    public function getTotalLeaveDaysAttribute()
    {
        $start = Carbon::parse($this->from_date);
        $end = Carbon::parse($this->to_date);

        // Simple calculation (includes weekends):
        return $end->diffInDays($start) + 1;

        // OR: If you want to exclude weekends (Workdays only):
        // return $end->diffInWeekdays($start) + 1;
    }

    /**
     * Scope a query to only include pending leave requests.
     * Usage in Controller: LeaveRequest::pending()->get();
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }


}
