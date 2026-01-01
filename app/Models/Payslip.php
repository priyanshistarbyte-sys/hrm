<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payslip extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'payslips';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'employee_id',
        'user_id',
        'month',
        'total_days',
        'holidays',
        'working_days',
        'leave_days',
        'leave_hours',
        'monthly_salary',
        'per_day_salary',
        'per_hour_salary',
        'deduction_amount',
        'net_salary',
        'status',
        'created_by',
    ];

    /**
     * Cast attributes
     */
    protected $casts = [
        'leave_hours'      => 'float',
        'monthly_salary'   => 'float',
        'per_day_salary'   => 'float',
        'per_hour_salary'  => 'float',
        'deduction_amount' => 'float',
        'net_salary'       => 'float',
    ];

    /**
     * Relationship: Payslip belongs to Employee
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Scope: Filter by month (YYYY-MM)
     */
    public function scopeForMonth($query, $month)
    {
        return $query->where('month', $month);
    }

    /**
     * Helper: Check if payslip is paid
     */
    public function isPaid(): bool
    {
        return $this->status === 'Paid';
    }
}