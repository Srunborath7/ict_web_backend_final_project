 <!-- Mobile Sidebar Backdrop -->
    <div id="sidebarBackdrop" class="sidebar-backdrop"></div>
<!-- Sidebar -->
    <aside id="sidebar" class="sidebar">
      <div class="sidebar-header">
        <a href="/dashboard" class="sidebar-brand">
          <div class="brand-logo-box" style="width: 38px; height: 38px; font-size: 1.15rem;">
            <i class="bi bi-cpu-fill"></i>
          </div>
          <span>ICT Center</span>
        </a>
        <button id="sidebarCloseBtn" class="btn btn-sm text-white d-lg-none" aria-label="Close sidebar">
          <i class="bi bi-x-lg"></i>
        </button>
      </div>

      <nav class="sidebar-nav">
        <div class="sidebar-section-label">Main Menu</div>
        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request() -> routeIs('dashboard') ? 'active' : '' }}">
          <i class="bi bi-grid-1x2-fill"></i>
          <span>Dashboard</span>
        </a>
        <a href="#registrations" class="sidebar-link">
          <i class="bi bi-people-fill"></i>
          <span>Students</span>
        </a>
        <a href="{{ route('courses') }}" class="sidebar-link {{ request() -> routeIs('courses') ? 'active' : '' }}">
          <i class="bi bi-journal-code"></i>
          <span>Courses</span> 
        </a>
        <a href="#analytics" class="sidebar-link">
          <i class="bi bi-bar-chart-line-fill"></i>
          <span>Analytics</span>
        </a>

        <div class="sidebar-section-label">Pages</div>
        <a href="login.html" class="sidebar-link">
          <i class="bi bi-box-arrow-in-right"></i>
          <span>Login UI</span>
        </a>
        <a href="register.html" class="sidebar-link">
          <i class="bi bi-person-plus-fill"></i>
          <span>Register UI</span>
        </a>
      </nav>

      <div class="sidebar-footer">
        <a href="login.html" class="sidebar-link mb-0">
          <i class="bi bi-box-arrow-left"></i>
          <span>Sign Out</span>
        </a>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
      <!-- Topbar -->
      <header class="topbar">
        <div class="d-flex align-items-center gap-3 flex-grow-1">
          <button id="sidebarToggleBtn" class="icon-btn d-lg-none" aria-label="Open sidebar">
            <i class="bi bi-list fs-5"></i>
          </button>

          <div class="position-relative topbar-search d-none d-sm-block">
            <i class="bi bi-search search-icon"></i>
            <input
              type="text"
              id="tableSearch"
              class="form-control"
              placeholder="Search students, courses..."
            />
          </div>
        </div>

        <div class="d-flex align-items-center gap-2 gap-md-3">
          <!-- Notifications -->
          <div class="dropdown">
            <button
              class="icon-btn position-relative"
              type="button"
              data-bs-toggle="dropdown"
              aria-expanded="false"
              aria-label="Notifications"
            >
              <i class="bi bi-bell"></i>
              <span
                class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"
              ></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="width: 280px;">
              <li class="px-2 py-1 fw-bold small text-muted">Notifications</li>
              <li><hr class="dropdown-divider" /></li>
              <li>
                <a class="dropdown-item rounded-2 py-2 small" href="#">
                  <div class="fw-semibold">New student enrolled</div>
                  <div class="text-muted">Web Backend Bootcamp &bull; 5m ago</div>
                </a>
              </li>
              <li>
                <a class="dropdown-item rounded-2 py-2 small" href="#">
                  <div class="fw-semibold">Monthly report ready</div>
                  <div class="text-muted">December summary &bull; 1h ago</div>
                </a>
              </li>
            </ul>
          </div>

          <!-- User Profile -->
          <div class="dropdown">
            <button
              class="btn d-flex align-items-center gap-2 border-0 p-1 rounded-3"
              type="button"
              data-bs-toggle="dropdown"
              aria-expanded="false"
            >
              <div class="avatar-circle">AD</div>
              <div class="text-start d-none d-md-block">
                <div class="fw-semibold small lh-sm">Admin User</div>
                <div class="text-muted" style="font-size: 0.74rem;">Coordinator</div>
              </div>
              <i class="bi bi-chevron-down small text-muted d-none d-md-inline"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
              <li>
                <a class="dropdown-item rounded-2 small" href="login.html">
                  <i class="bi bi-box-arrow-in-right me-2 text-brand"></i>Login Page
                </a>
              </li>
              <li>
                <a class="dropdown-item rounded-2 small" href="register.html">
                  <i class="bi bi-person-plus me-2 text-brand"></i>Register Page
                </a>
              </li>
              <li><hr class="dropdown-divider" /></li>
              <li>
                <a class="dropdown-item rounded-2 small text-danger" href="login.html">
                  <i class="bi bi-box-arrow-left me-2"></i>Sign Out
                </a>
              </li>
            </ul>
          </div>
        </div>
      </header>
