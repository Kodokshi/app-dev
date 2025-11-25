<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'LYDO Dashboard')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    /* ---------------- ROOT VARIABLES ---------------- */
    :root {
      --bs-primary: #1e40af;
      --bs-primary-dark: #1e3a8a;
      --bs-primary-light: #3b82f6;
      --bs-purple: #8b5cf6;
    }

    /* ---------------- BODY ---------------- */
    body {
      font-family: "Inter", sans-serif;
      min-height: 100vh;
      overflow-x: hidden;
      background: #f3f4f6;
    }

    .bg-gradient-primary {
      background: linear-gradient(to right, var(--bs-primary), var(--bs-primary-dark));
    }

    /* Border styles for stat cards */
    .border-b-primary { border-bottom: 4px solid var(--bs-primary) !important; }
    .border-b-success { border-bottom: 4px solid #10b981 !important; }
    .border-b-warning { border-bottom: 4px solid #f97316 !important; }
    .border-b-purple { border-bottom: 4px solid var(--bs-purple) !important; }

    /* ---------------- SIDEBAR ---------------- */
    .sidebar {
      background-color: var(--bs-primary-dark);
      width: 15rem;
    }

    .sidebar-link {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.75rem 1rem;
      border-radius: 0.5rem;
      color: #bfdbfe;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.2s;
    }
    .sidebar-link:hover {
      background-color: rgba(30, 64, 175, 0.5);
      color: #fff;
    }
    .sidebar-active {
      background-color: #1d4ed8;
      color: #fff;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
    }

    /* ---------------- MAIN LAYOUT ---------------- */
    .layout-wrapper {
      display: flex;
      flex-direction: column;
      height: 100vh;
    }

    .main-row {
      flex: 1;
      display: flex;
      overflow: hidden;
    }

    .main-content {
      overflow-y: auto;
      flex: 1;
      padding: 1.5rem;
    }

    /* Responsive sidebar */
    @media (max-width: 991px) {
      .sidebar {
        position: fixed;
        left: -250px;
        top: 76px;
        width: 250px;
        height: calc(100% - 76px);
        transition: all 0.3s ease;
        z-index: 1030;
      }
      .sidebar.show { left: 0; }
      .main-content { padding: 1rem; }
    }

    /* ---------------- BUTTONS ---------------- */
    .btn-primary-custom {
      background-color: var(--bs-primary-dark);
      color: white;
      font-weight: 500;
      border: none;
    }
    .btn-primary-custom:hover {
      background-color: var(--bs-primary);
    }

    /* Additional styles from pages */
    @yield('additional-styles')
  </style>

  @stack('styles')
</head>

<body class="bg-light text-dark layout-wrapper">
  <header class="bg-gradient-primary text-white py-3 px-4 shadow-lg flex-shrink-0 d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-3">
      <img src="{{ asset('images/skLogo.png') }}" alt="LYDO Logo" class="rounded-circle border border-white border-opacity-50 shadow" style="width: 40px; height: 40px; object-fit: cover" />
      <div>
        <h1 class="h5 mb-0 fw-bold">@yield('page-title', 'Dashboard')</h1>
        <p class="small mb-0 opacity-75">Local Youth Development Office</p>
      </div>
    </div>
    <button class="btn btn-light d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
  </header>

  <div class="d-flex main-row">
    <aside class="sidebar d-flex flex-column shadow">
      <nav class="flex-grow-1 px-3 py-4 overflow-y-auto">
        
        <a href="{{ url('lydo/') }}" class="sidebar-link {{ request()->is('lydo') || request()->is('lydo/') ? 'sidebar-active' : '' }}">
          <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="{{ url('lydo/reviewQueue') }}" class="sidebar-link {{ request()->is('lydo/reviewQueue*') ? 'sidebar-active' : '' }}">
          <i class="bi bi-list-check"></i> Review Queue
        </a>

        <a href="{{ url('lydo/allProjects') }}" class="sidebar-link {{ request()->is('lydo/allProjects*') ? 'sidebar-active' : '' }}">
          <i class="bi bi-folder2-open"></i> All Projects
        </a>

        <a href="{{ url('lydo/barangays') }}" class="sidebar-link {{ request()->is('lydo/barangays*') ? 'sidebar-active' : '' }}">
          <i class="bi bi-houses"></i> Barangays
        </a>

        <a href="{{ url('lydo/reports') }}" class="sidebar-link {{ request()->is('lydo/reports*') ? 'sidebar-active' : '' }}">
          <i class="bi bi-bar-chart-line"></i> Reports
        </a>

        <a href="{{ url('lydo/notifications') }}" class="sidebar-link {{ request()->is('lydo/notifications*') ? 'sidebar-active' : '' }}">
          <i class="bi bi-bell"></i> Notifications
        </a>

        <a href="{{ url('lydo/userManagement') }}" class="sidebar-link {{ request()->is('lydo/userManagement*') ? 'sidebar-active' : '' }}">
          <i class="bi bi-people"></i> Users
        </a>

        <a href="{{ url('lydo/profile') }}" class="sidebar-link {{ request()->is('lydo/profile*') ? 'sidebar-active' : '' }}">
          <i class="bi bi-person-circle"></i> Profile
        </a>

      </nav>
      
      <div class="p-3 border-top border-primary border-opacity-50">
        <a href="{{ url('/') }}" class="btn btn-danger w-100 d-flex align-items-center justify-content-center gap-2 shadow-sm fw-medium">
          <i class="bi bi-box-arrow-right"></i> Sign Out
        </a>
      </div>
    </aside>

    <main class="main-content">
      @yield('content')
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Toggle sidebar on mobile
    const sidebar = document.querySelector('.sidebar');
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
      sidebar.classList.toggle('show');
    });
  </script>

  @stack('scripts')
</body>
</html>