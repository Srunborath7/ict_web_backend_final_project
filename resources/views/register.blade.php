<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register | ICT Dashboard</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap 5 & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />

  <!-- Custom Theme CSS -->
  <link rel="stylesheet" href="css/style.css" />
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

          <h2 class="fw-bold mb-3 lh-sm">Create your account in seconds</h2>
          <p class="text-white-50 mb-4">
            Join the ICT Center platform to manage classes, track student progress, and collaborate effortlessly.
          </p>

          <div class="mt-4">
            <div class="auth-feature-item">
              <span class="auth-feature-icon"><i class="bi bi-person-check"></i></span>
              <span>Quick onboarding for staff &amp; students</span>
            </div>
            <div class="auth-feature-item">
              <span class="auth-feature-icon"><i class="bi bi-calendar2-week"></i></span>
              <span>Unified schedules and course updates</span>
            </div>
            <div class="auth-feature-item">
              <span class="auth-feature-icon"><i class="bi bi-laptop"></i></span>
              <span>Access seamlessly on any device</span>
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
         @if ($errors->any())
          <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
            <ul class="mb-0 ps-3">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
        <div class="mb-4">
          <h3 class="fw-bold mb-1">Create Account</h3>
          <p class="text-muted mb-0">Fill in your details below to get started.</p>
        </div>

        <form id="registerForm" action="{{ route("register.post") }}" method="POST" novalidate>
            @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label for="firstName" class="form-label fw-semibold small">First Name</label>
              <div class="input-group input-icon-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" class="form-control" id="firstName" name='first_name' placeholder="Sokha" required />
              </div>
            </div>

            <div class="col-md-6">
              <label for="lastName" class="form-label fw-semibold small">Last Name</label>
              <div class="input-group input-icon-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" class="form-control" id="lastName" name = "last_name" placeholder="Dara" required />
              </div>
            </div>

            <div class="col-12">
              <label for="registerEmail" class="form-label fw-semibold small">Email Address</label>
              <div class="input-group input-icon-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" class="form-control" id="registerEmail" name = 'email'placeholder="name@ictcenter.edu" required />
              </div>
            </div>

            <div class="col-12">
              <label for="userRole" class="form-label fw-semibold small">Role / Department</label>
              <div class="input-group input-icon-group">
                <span class="input-group-text"><i class="bi bi-briefcase"></i></span>
                <select class="form-select" id="userRole" name="role" required>
                  <option value="" selected disabled>Select your role</option>
                  <option value="student">Student</option>
                  <option value="instructor">Instructor</option>
                  <option value="admin">Administrator</option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <label for="registerPassword" class="form-label fw-semibold small">Password</label>
              <div class="input-group input-icon-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input
                  type="password"
                  class="form-control"
                  id="registerPassword"
                  name="password"
                  placeholder="Min. 6 characters"
                  minlength="6"
                  required
                />
                <button
                  class="btn toggle-password-btn"
                  type="button"
                  data-toggle-password="#registerPassword"
                  aria-label="Toggle password visibility"
                >
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <div class="col-md-6">
              <label for="confirmPassword" class="form-label fw-semibold small">Confirm Password</label>
              <div class="input-group input-icon-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input
                  type="password"
                  class="form-control"
                  id="confirmPassword"
                  name="password_confirmation"
                  placeholder="Repeat password"
                  minlength="6"
                  required
                />
                <button
                  class="btn toggle-password-btn"
                  type="button"
                  data-toggle-password="#confirmPassword"
                  aria-label="Toggle confirm password visibility"
                >
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>
          </div>

          <div id="registerError" class="alert alert-danger py-2 px-3 small mt-3 d-none" role="alert"></div>
          <div class="form-check my-4">
            <input class="form-check-input" type="checkbox" id="agreeTerms" name="terms" required />
            <label class="form-check-label small text-muted" for="agreeTerms">
              I agree to the <a href="#" class="fw-semibold">Terms of Service</a> and
              <a href="#" class="fw-semibold">Privacy Policy</a>
            </label>
          </div>

          <button type="submit" class="btn btn-brand w-100 mb-4">
            <i class="bi bi-person-plus me-2"></i>Create Account
          </button>
        </form>

        <p class="text-center text-muted small mb-0">
          Already have an account?
          <a href="{{ route("login") }}" class="fw-bold">Sign in here</a>
        </p>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset("js/index.js") }}"></script>
</body>
</html>
