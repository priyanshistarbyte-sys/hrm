<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id',
        'attendance_date',
        'clock_in',
        'clock_out',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'clock_in' => 'datetime',
            'clock_out' => 'datetime',
        ];
    }

    public function getLateMinutesAttribute(): int
    {
        if (!$this->clock_in) {
            return 0;
        }

        $workdayStart = $this->clock_in->copy()->setTimeFromTimeString(config('attendance.workday_start'));

        return max(0, $workdayStart->diffInMinutes($this->clock_in, false));
    }

    public function isLate(): bool
    {
        return $this->late_minutes > 0;
    }

    public function isEarlyDeparture(): bool
    {
        if (!$this->clock_out) {
            return false;
        }

        $workdayEnd = $this->clock_out->copy()->setTimeFromTimeString(config('attendance.workday_end'));

        return $this->clock_out->lessThan($workdayEnd);
    }

    public function getWorkedMinutesAttribute(): int
    {
        if (!$this->clock_in || !$this->clock_out) {
            return 0;
        }

        $workdayStart = Carbon::parse($this->attendance_date->format('Y-m-d') . ' ' . config('attendance.workday_start'));
        $workdayEnd = Carbon::parse($this->attendance_date->format('Y-m-d') . ' ' . config('attendance.workday_end'));
        $countedStart = $this->clock_in->greaterThan($workdayStart) ? $this->clock_in : $workdayStart;
        $countedEnd = $this->clock_out->lessThan($workdayEnd) ? $this->clock_out : $workdayEnd;

        return $countedEnd->greaterThan($countedStart)
            ? $countedStart->diffInMinutes($countedEnd)
            : 0;
    }

    public function getWorkedHoursAttribute(): string
    {
        return sprintf('%d:%02d', intdiv($this->worked_minutes, 60), $this->worked_minutes % 60);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}