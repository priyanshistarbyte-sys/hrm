@php
    use Carbon\Carbon;
@endphp
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="fw-semibold text-success">
            Attendance Report : {{ Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y') }}
        </span>
        <div class="d-flex flex-wrap gap-3 small">
            <span><i class="fas fa-check text-success"></i> Present</span>
            <span><i class="fas fa-times text-danger"></i> Absent</span>
            <span><i class="fas fa-flag text-danger"></i> On Leave</span>
            <span><i class="fas fa-ban text-muted"></i> Day Off</span>
            <span><i class="fas fa-star" style="color:#f5c518;"></i> Holiday</span>
            <span class="text-muted">– Future</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle mb-0" style="min-width: 900px;">
                <thead class="table-light">
                    <tr>
                        <th class="text-start" style="position:sticky; left:0; z-index:2; background:#f8f9fa; min-width:170px;">Employee</th>
                        @foreach($grid['days'] as $day)
                            <th class="px-1 {{ $day['isOff'] ? 'text-muted' : '' }}"
                                style="{{ $day['isHoliday'] ? 'background:#fff8dd;' : ($day['isToday'] ? 'background:#e7f1ff;' : '') }}">
                                {{ $day['day'] }}
                                <br><small class="text-muted">{{ $day['dow'] }}</small>
                            </th>
                        @endforeach
                        <th style="min-width:70px;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($grid['rows'] as $row)
                        <tr>
                            <td class="text-start" style="position:sticky; left:0; z-index:1; background:#fff;">
                                {{ $row['employee']->name }}
                            </td>
                            @foreach($grid['days'] as $day)
                                @php $cell = $row['cells'][$day['day']]; @endphp
                                <td class="px-1"
                                    style="{{ $day['isHoliday'] ? 'background:#fff8dd;' : ($day['isOff'] ? 'background:#fafafa;' : ($day['isToday'] ? 'background:#f0f7ff;' : '')) }}">
                                    @switch($cell)
                                        @case('present')
                                            <i class="fas fa-check text-success"></i>
                                            @break
                                        @case('absent')
                                            <i class="fas fa-times text-danger"></i>
                                            @break
                                        @case('leave')
                                            <i class="fas fa-flag text-danger"></i>
                                            @break
                                        @case('holiday')
                                            <i class="fas fa-star" style="color:#f5c518;" title="Holiday"></i>
                                            @break
                                        @case('off')
                                            <i class="fas fa-ban text-muted"></i>
                                            @break
                                        @case('future')
                                            <span class="text-muted">–</span>
                                            @break
                                    @endswitch
                                </td>
                            @endforeach
                            <td class="fw-semibold text-success">
                                {{ rtrim(rtrim(number_format($row['total'], 1), '0'), '.') }}<small class="text-muted">/{{ $grid['workingDays'] }}</small>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($grid['days']) + 2 }}" class="text-muted py-3">No employees to show.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
