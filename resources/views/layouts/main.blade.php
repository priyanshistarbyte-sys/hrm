<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'HRM') }}</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">

     <!-- Toastr CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
    
    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/jquery.dataTables.min.css') }}">
    
    <!-- Custom DataTable CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/datatable-custom.css') }}">
    
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="auth-logo">HR</div>
        </div>
         @include('partials.sidebar')
      
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <header class="header">
            <div class="d-flex align-items-center">
                <button class="mobile-menu-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="header-title">
                    @yield('page-title')
                </div>
            </div>
           <div class="header-actions">
                <div class="dropdown">
                    <span>{{ auth()->user()->name }}</span>
                    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-primary btn-icon action-btn" style="margin-left: 1rem;">
                        <i class="fas fa-user-cog"></i> Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success btn-icon action-btn" style="margin-left: 0.5rem;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                   
                </div>
            </div>
        </header>

        <!-- Content -->
        <div class="content">
          @yield('content')
        </div>
    </div>
    
    <!-- Notification Panel -->
    @if(in_array(auth()->user()->role, ['Employee', 'Admin']))
    <div id="notificationPanel" class="notification-panel">
        <div class="notification-header">
            <h5>Notifications</h5>
            <div>
                <button id="markAllRead" class="btn btn-sm btn-outline-primary">Clear All</button>
                <button id="closeNotifications" class="btn btn-sm btn-secondary">&times;</button>
            </div>
        </div>
        <div class="notification-body" id="notificationList">
            <div class="text-center p-3">
                <i class="fas fa-spinner fa-spin"></i> Loading...
            </div>
        </div>
    </div>
    <div id="notificationOverlay" class="notification-overlay"></div>
    @endif
    <div id="commonModal" class="modal" tabindex="-1" aria-labelledby="exampleModalLongTitle" aria-modal="true"
        role="dialog" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="body">
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sidebar Overlay for Mobile -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>
    
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/date-input.js') }}"></script>
    <!-- Bootstrap Bundle JS -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
     <!-- Toastr JS -->
    <script src="{{ asset('assets/js/toastr.js') }}"></script>
    <script src="{{ asset('assets/js/toastr.min.js') }}"></script>

    <!-- SweetAlert JS -->
    <script src="{{ asset('assets/js/sweetalert.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>

     <!-- Initialize Toastr Notifications -->
    <script>
        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif

        @if (session('info'))
            toastr.info("{{ session('info') }}");
        @endif

        @if (session('warning'))
            toastr.warning("{{ session('warning') }}");
        @endif
    </script>
    
    <script>
        // Mobile sidebar toggle
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            
            sidebar.classList.toggle('open');
            
            if (sidebar.classList.contains('open')) {
                overlay.style.display = 'block';
            } else {
                overlay.style.display = 'none';
            }
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.querySelector('.mobile-menu-toggle');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(event.target) && 
                !toggle.contains(event.target) && 
                sidebar.classList.contains('open')) {
                toggleSidebar();
            }
        });
        
        @if(in_array(auth()->user()->role, ['Employee', 'Admin']))
        // Notification System
        let notificationPanel = document.getElementById('notificationPanel');
        let notificationOverlay = document.getElementById('notificationOverlay');
        let notificationToggle = document.getElementById('notificationToggle');
        let closeNotifications = document.getElementById('closeNotifications');
        let markAllRead = document.getElementById('markAllRead');
        let notificationBadge = document.getElementById('notificationBadge');
        let notificationList = document.getElementById('notificationList');
        
        // Toggle notification panel
        notificationToggle.addEventListener('click', function(e) {
            e.preventDefault();
            openNotificationPanel();
        });
        
        // Close notification panel
        closeNotifications.addEventListener('click', closeNotificationPanel);
        notificationOverlay.addEventListener('click', closeNotificationPanel);
        
        // Mark all as read
        markAllRead.addEventListener('click', function() {
            fetch(`{{ url('/notifications/read-all') }}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadNotifications();
                    updateNotificationBadge();
                }
            });
        });
        
        function openNotificationPanel() {
            notificationPanel.classList.add('open');
            notificationOverlay.classList.add('show');
            loadNotifications();
        }
        
        function closeNotificationPanel() {
            notificationPanel.classList.remove('open');
            notificationOverlay.classList.remove('show');
        }
        
        function loadNotifications() {
            fetch(`{{ url('/notifications') }}`)
                .then(response => response.json())
                .then(notifications => {
                    displayNotifications(notifications);
                })
                .catch(error => {
                    notificationList.innerHTML = '<div class="text-center p-3 text-muted">Error loading notifications</div>';
                });
        }
        
        function displayNotifications(notifications) {
            if (notifications.length === 0) {
                notificationList.innerHTML = '<div class="text-center p-3 text-muted">No notifications</div>';
                return;
            }
            
            let html = '';
            notifications.forEach(notification => {
                const timeAgo = formatTimeAgo(new Date(notification.created_at));
                const unreadClass = !notification.is_read ? 'unread' : '';
                
                html += `
                    <div class="notification-item ${unreadClass}" data-id="${notification.id}">
                        <div class="notification-content" onclick="markAsRead(${notification.id}, this.parentElement)">
                            <div class="notification-title">${notification.title}</div>
                            <div class="notification-message">${notification.message}</div>
                            <div class="notification-time">${timeAgo}</div>
                        </div>
                        <button class="notification-delete" onclick="deleteNotification(${notification.id}, this.parentElement)" title="Delete">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                `;
            });
            
            notificationList.innerHTML = html;
        }
        
        function deleteNotification(notificationId, element) {
            fetch(`{{ url('/notifications') }}/${notificationId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    element.remove();
                    updateNotificationBadge();
                }
            });
        }
        
        function markAsRead(notificationId, element) {
            if (!element.classList.contains('unread')) return;
            
            fetch(`{{ url('/notifications') }}/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    element.classList.remove('unread');
                    updateNotificationBadge();
                }
            });
        }
        
        function updateNotificationBadge() {
            fetch(`{{ url('/notifications/unread-count') }}`)
                .then(response => response.json())
                .then(data => {
                    if (data.count > 0) {
                        notificationBadge.textContent = data.count;
                        notificationBadge.style.display = 'inline-block';
                    } else {
                        notificationBadge.style.display = 'none';
                    }
                });
        }
        
        function formatTimeAgo(date) {
            const now = new Date();
            const diffInSeconds = Math.floor((now - date) / 1000);
            
            if (diffInSeconds < 60) return 'Just now';
            if (diffInSeconds < 3600) return Math.floor(diffInSeconds / 60) + 'm ago';
            if (diffInSeconds < 86400) return Math.floor(diffInSeconds / 3600) + 'h ago';
            return Math.floor(diffInSeconds / 86400) + 'd ago';
        }
        
        // Load notification count on page load
        updateNotificationBadge();
        
        // Refresh notification count every 30 seconds
        setInterval(updateNotificationBadge, 30000);
        @endif
    </script>
    @stack('scripts')
</body>
</html>