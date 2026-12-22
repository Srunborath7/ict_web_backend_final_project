<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | ICT Dashboard</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap 5 & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />

  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>
<body>
  <main class="auth-wrapper">
    <div class="auth-card row g-0">
      <!-- Left Brand Panel -->
      <div class="col-lg-5 auth-brand-panel d-none d-lg-flex">
        <div class="auth-brand-content">
          <div class="d-flex align-items-center gap-3 mb-4">
            <div class="brand-logo-box">
              <i class="bi bi-cpu-fill"></i>
            </div>
            <div>
              <h5 class="mb-0 fw-bold">ICT Center</h5>
              <small class="text-white-50">Management Portal</small>
            </div>
          </div>

          <h2 class="fw-bold mb-3 lh-sm">Welcome back to your workspace</h2>
          <p class="text-white-50 mb-4">
            Monitor courses, student registrations, attendance, and center performance from one clean dashboard.
          </p>

          <div class="mt-4">
            <div class="auth-feature-item">
              <span class="auth-feature-icon"><i class="bi bi-shield-check"></i></span>
              <span>Role-based secure portal access</span>
            </div>
            <div class="auth-feature-item">
              <span class="auth-feature-icon"><i class="bi bi-graph-up-arrow"></i></span>
              <span>Real-time enrollment &amp; analytics</span>
            </div>
            <div class="auth-feature-item">
              <span class="auth-feature-icon"><i class="bi bi-lightning-charge"></i></span>
              <span>Fast, clean &amp; mobile-ready UI</span>
            </div>
          </div>
        </div>

        <div class="auth-brand-content pt-4 border-top border-white border-opacity-10">
          <small class="text-white-50">&copy; 2026 ICT Center. All rights reserved.</small>
        </div>
      </div>

      <!-- Right Form Panel -->
      <div class="col-lg-7 auth-form-panel">
        <div class="d-flex align-items-center justify-content-between mb-4 d-lg-none">
          <div class="d-flex align-items-center gap-2">
            <span class="badge bg-brand p-2 rounded-3"><i class="bi bi-cpu-fill fs-5"></i></span>
            <span class="fw-bold fs-5 text-brand">ICT Center</span>
          </div>
        </div>

        <div class="mb-4">
          <h3 class="fw-bold mb-1">Sign In</h3>
          <p class="text-muted mb-0">Enter your credentials to access your dashboard.</p>
        </div>

        <form id="loginForm" action="{{ route('login.post') }}" method="POST" novalidate>
          @csrf
          <div class="mb-3">
            <label for="loginEmail" class="form-label fw-semibold small">Email Address</label>
            <div class="input-group input-icon-group">
              <span class="input-group-text"><i class="bi bi-envelope"></i></span>
              <input
                type="email"
                class="form-control"
                id="loginEmail"
                name = "email"
                placeholder="name@ictcenter.edu"
                required
              />
            </div>
          </div>

          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center">
              <label for="loginPassword" class="form-label fw-semibold small">Password</label>
              <a href="#" class="small fw-semibold">Forgot password?</a>
            </div>
            <div class="input-group input-icon-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input
                type="password"
                class="form-control"
                id="loginPassword"
                name = "password"
                placeholder="Enter your password"
                required
              />
              <button
                class="btn toggle-password-btn"
                type="button"
                data-toggle-password="#loginPassword"
                aria-label="Toggle password visibility"
              >
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="rememberMe" name="remember" />
              <label class="form-check-label small text-muted" for="rememberMe">
                Remember me for 30 days
              </label>
            </div>
          </div>

          <button type="submit" class="btn btn-brand w-100 mb-3">
            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
          </button>

          <a href="{{ route('dashboard') }}" class="btn btn-outline-brand w-100 mb-4">
            Preview Dashboard Directly
          </a>
        </form>

        <p class="text-center text-muted small mb-0">
          Don't have an account?
          <a href="{{ route('register') }}" class="fw-bold">Create an account</a>
        </p>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset("js/index.js") }}"></script>
</body>
</html>
