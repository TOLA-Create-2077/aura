<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Restaurant</title>

    <link rel="icon" type="image" href="{{ asset('images/logo.jpg') }}">

    <!-- Google Font: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome 6.5.2 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Shared Admin CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <style>
        /* Popup Modal Custom CSS */
        .aura-modal-overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex; align-items: center; justify-content: center;
            z-index: 9999;
            opacity: 0; visibility: hidden;
            transition: all 0.3s ease;
        }
        .aura-modal-overlay.active {
            opacity: 1; visibility: visible;
        }
        .aura-modal-box {
            background: #ffffff;
            width: 100%; max-width: 480px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transform: translateY(-20px);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .aura-modal-overlay.active .aura-modal-box {
            transform: translateY(0);
        }
        .aura-modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid #F1E5E9;
            display: flex; align-items: center; justify-content: space-between;
        }
        .aura-modal-header h3 {
            margin: 0; font-size: 18px; color: #202124; font-weight: 700;
        }
        .aura-modal-close {
            background: none; border: none; font-size: 18px; color: #777777; cursor: pointer;
        }
        .aura-modal-body {
            padding: 24px;
        }
        .aura-form-group {
            margin-bottom: 16px;
        }
        .aura-form-group label {
            display: block; font-size: 13px; font-weight: 600; color: #202124; margin-bottom: 6px;
        }
        .aura-form-control {
            width: 100%; padding: 10px 14px; border: 1px solid #E0E0E0; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s;
        }
        .aura-form-control:focus {
            border-color: #A93055;
        }
        .aura-modal-footer {
            padding: 16px 24px; background: #FCFAF8; border-top: 1px solid #F1E5E9; display: flex; justify-content: flex-end; gap: 12px;
        }
        .aura-btn-cancel {
            padding: 10px 18px; background: #E0E0E0; color: #333; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;
        }
        .aura-btn-submit {
            padding: 10px 18px; background: #A93055; color: #fff; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="admin-layout">
        
        <!-- SIDEBAR -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-brand">
                <div class="sidebar-logo-container">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Aura Logo" class="sidebar-logo">
                </div>
                <div class="sidebar-title-wrap">
                    <h2>AURA</h2>
                    <p>Restaurant Admin</p>
                </div>
            </div>

            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <div class="nav-icon"><i class="fa-solid fa-chart-line"></i></div>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <div class="nav-icon"><i class="fa-solid fa-folder-open"></i></div>
                    <span>Categories</span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <div class="nav-icon"><i class="fa-solid fa-utensils"></i></div>
                    <span>Products</span>
                </a>
                
                <!-- Added Venues Menu Link -->
                <a href="{{ route('admin.venues.index') }}" class="nav-link {{ request()->routeIs('admin.venues.*') ? 'active' : '' }}">
                    <div class="nav-icon"><i class="fa-solid fa-building"></i></div>
                    <span>Venues</span>
                </a>

                <!-- Added Meetings & Events Menu Link -->
                <a href="{{ route('admin.meetings.index') }}" class="nav-link {{ request()->routeIs('admin.meetings.*') ? 'active' : '' }}">
                    <div class="nav-icon"><i class="fa-solid fa-calendar-days"></i></div>
                    <span>Meetings & Events</span>
                </a>

                <a href="{{ route('admin.reservations.index') }}" class="nav-link {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
                    <div class="nav-icon"><i class="fa-solid fa-calendar-check"></i></div>
                    <span>Reservations</span>
                </a>
                <a href="{{ route('admin.contacts.index') }}" class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                    <div class="nav-icon"><i class="fa-solid fa-address-book"></i></div>
                    <span>Contacts</span>
                </a>
            </nav>
        </aside>

        <!-- MAIN AREA -->
        <div class="admin-main-wrapper">
            
            <!-- TOP HEADER -->
            <header class="admin-topbar">
                <div class="topbar-left">
                    <button type="button" class="mobile-toggle" onclick="toggleSidebar()">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h1 class="page-title">@yield('header', 'Dashboard')</h1>
                </div>

                <div class="topbar-right">
                    <div class="profile-dropdown-container" id="profileDropdownContainer">
                        <button type="button"
                                class="profile-trigger-btn"
                                id="profileDropdownBtn"
                                aria-haspopup="true"
                                aria-expanded="false"
                                onclick="toggleProfileDropdown(event)">
                            <div class="welcome-box">
                                <span class="welcome-text">Welcome back,</span>
                                <span class="admin-name-text">{{ auth()->user()->name ?? 'Admin' }}</span>
                            </div>
                            <div class="topbar-avatar">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            </div>
                            <i class="fa-solid fa-chevron-down profile-chevron"></i>
                        </button>

                        <!-- DROPDOWN MENU -->
                        <div class="aura-profile-dropdown" id="auraProfileDropdown">
                            <div class="aura-dropdown-header">
                                <div class="aura-dropdown-avatar">
                                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                                </div>
                                <div class="aura-dropdown-user-info">
                                    <div class="aura-dropdown-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                                    <div class="aura-dropdown-email">{{ auth()->user()->email ?? '' }}</div>
                                    <div class="aura-dropdown-badge">
                                        <i class="fa-solid fa-shield-halved"></i> {{ ucfirst(auth()->user()->role ?? 'Administrator') }}
                                    </div>
                                </div>
                            </div>

                            <div class="aura-dropdown-divider"></div>

                            <div class="aura-dropdown-body">
                                <!-- Edit Profile Popup Trigger -->
                                <button type="button" class="aura-dropdown-item" style="width:100%; border:none; background:none; text-align:left; cursor:pointer;" onclick="openModal('editProfileModal')">
                                    <div class="aura-item-icon"><i class="fa-solid fa-pen-to-square"></i></div>
                                    <div class="aura-item-content">
                                        <span class="aura-item-title">Edit Profile</span>
                                        <span class="aura-item-desc">Update name and email</span>
                                    </div>
                                    <i class="fa-solid fa-chevron-right aura-item-arrow"></i>
                                </button>

                                <!-- Change Password Popup Trigger -->
                                <button type="button" class="aura-dropdown-item" style="width:100%; border:none; background:none; text-align:left; cursor:pointer;" onclick="openModal('changePasswordModal')">
                                    <div class="aura-item-icon"><i class="fa-solid fa-key"></i></div>
                                    <div class="aura-item-content">
                                        <span class="aura-item-title">Change Password</span>
                                        <span class="aura-item-desc">Secure your account</span>
                                    </div>
                                    <i class="fa-solid fa-chevron-right aura-item-arrow"></i>
                                </button>
                            </div>

                            <div class="aura-dropdown-divider"></div>

                            <div class="aura-dropdown-footer">
                                <form method="POST" action="{{ route('logout') }}" style="width: 100%;">
                                    @csrf
                                    <button type="submit" class="aura-dropdown-logout-btn">
                                        <div class="aura-item-icon">
                                            <i class="fa-solid fa-right-from-bracket"></i>
                                        </div>
                                        <div class="aura-item-content" style="text-align: left;">
                                            <span class="aura-item-title">Logout</span>
                                            <span class="aura-item-desc">Sign out of your account</span>
                                        </div>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- CONTENT AREA -->
            <main class="admin-content">
                @if(session('success'))
                    <div style="background: #E6F4EA; color: #137333; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
                        {{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div style="background: #FCE8E6; color: #C5221F; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
                        <ul style="margin: 0; padding-left: 15px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

        </div>
    </div>

    <!-- ================= POPUP MODALS ================= -->
    
    <!-- 1. Edit Profile Modal -->
    <div class="aura-modal-overlay" id="editProfileModal">
        <div class="aura-modal-box">
            <div class="aura-modal-header">
                <h3>Edit Profile</h3>
                <button type="button" class="aura-modal-close" onclick="closeModal('editProfileModal')">&times;</button>
            </div>
            <form action="{{ route('admin.profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="aura-modal-body">
                    <div class="aura-form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" class="aura-form-control" value="{{ auth()->user()->name }}" required>
                    </div>
                    <div class="aura-form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" class="aura-form-control" value="{{ auth()->user()->email }}" required>
                    </div>
                </div>
                <div class="aura-modal-footer">
                    <button type="button" class="aura-btn-cancel" onclick="closeModal('editProfileModal')">Cancel</button>
                    <button type="submit" class="aura-btn-submit">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 2. Change Password Modal -->
    <div class="aura-modal-overlay" id="changePasswordModal">
        <div class="aura-modal-box">
            <div class="aura-modal-header">
                <h3>Change Password</h3>
                <button type="button" class="aura-modal-close" onclick="closeModal('changePasswordModal')">&times;</button>
            </div>
            <form action="{{ route('admin.profile.password') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="aura-modal-body">
                    <div class="aura-form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" class="aura-form-control" required>
                    </div>
                    <div class="aura-form-group">
                        <label>New Password</label>
                        <input type="password" name="password" class="aura-form-control" required>
                    </div>
                    <div class="aura-form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="aura-form-control" required>
                    </div>
                </div>
                <div class="aura-modal-footer">
                    <button type="button" class="aura-btn-cancel" onclick="closeModal('changePasswordModal')">Cancel</button>
                    <button type="submit" class="aura-btn-submit">Update Password</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            sidebar.classList.toggle('mobile-open');
        }

        function toggleProfileDropdown(event) {
            event.stopPropagation();
            const container = document.getElementById('profileDropdownContainer');
            const btn = document.getElementById('profileDropdownBtn');
            const isOpen = container.classList.toggle('active');
            btn.setAttribute('aria-expanded', isOpen);
        }

        // Modal Functions
        function openModal(modalId) {
            document.getElementById(modalId).classList.add('active');
            document.getElementById('profileDropdownContainer').classList.remove('active');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        window.addEventListener('click', function(e) {
            const container = document.getElementById('profileDropdownContainer');
            const btn = document.getElementById('profileDropdownBtn');
            if (container && !container.contains(e.target)) {
                container.classList.remove('active');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            }
        });

        window.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const container = document.getElementById('profileDropdownContainer');
                const btn = document.getElementById('profileDropdownBtn');
                if (container) {
                    container.classList.remove('active');
                    if (btn) btn.setAttribute('aria-expanded', 'false');
                }
                closeModal('editProfileModal');
                closeModal('changePasswordModal');
            }
        });
    </script>
</body>
</html>