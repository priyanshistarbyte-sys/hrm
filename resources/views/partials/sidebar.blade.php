  <nav class="sidebar-nav">
     @can('dashboard-manage')
    <div class="nav-item">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-home nav-icon"></i>
            Dashboard
        </a>
    </div>
    @endcan
    @can('user-manage')
    <div class="nav-item">
        <a href="{{ route('user.index') }}" class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
            <i class="fas fa-users nav-icon"></i>
            User
        </a>
    </div>
    @endcan
    @can('employee-manage')
    <div class="nav-item">
        <a href="{{ route('employee.index') }}" class="nav-link {{ request()->routeIs('employee.*') ? 'active' : '' }}">
            <i class="fas fa-briefcase nav-icon"></i>
            Employee
        </a>
    </div>
    @endcan
    @can('leave-manage')
    <div class="nav-item">
        <a href="{{ route('leave.index') }}" class="nav-link {{ request()->routeIs('leave.*') ? 'active' : '' }}">
            <i class="fas fa-calendar-alt nav-icon"></i>
            Leave
        </a>
    </div>
    @endcan
    @can('payslip-manage')
    <div class="nav-item">
        <a href="{{ route('payslips.index') }}" class="nav-link {{ request()->routeIs('payslips.*') ? 'active' : '' }}"> 
            <i class="fas fa-file-invoice-dollar nav-icon"></i>
            Payslips
        </a>
    </div>
    @endcan
    @can('attendance-manage')
    <div class="nav-item">
        <a href="{{ route('attendance.index') }}" class="nav-link {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
            <i class="fas fa-user-clock nav-icon"></i>
            Attendance
        </a>
    </div>
    @endcan
    @if(auth()->user()->role === 'Admin')
    <div class="nav-item">
        <a href="{{ route('holiday.index') }}" class="nav-link {{ request()->routeIs('holiday.*') ? 'active' : '' }}">
            <i class="fas fa-calendar-day nav-icon"></i>
            Holidays
        </a>
    </div>
    @endif
    @can('notification-manage')
        @if(in_array(auth()->user()->role, ['Employee', 'Admin']))
            <div class="nav-item">
                <a href="#" class="nav-link" id="notificationToggle">
                    <i class="fas fa-bell nav-icon"></i>
                    Notifications
                    <span id="notificationBadge" class="badge bg-danger" style="display: none;">0</span>
                </a>
            </div>
        @endif
    @endcan
</nav>