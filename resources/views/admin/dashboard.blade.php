@extends('layout.master')
@section('title', 'Dashboard | ICT Center')

@section('content')
    <!-- Page Header -->
    <div id="overview" class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Dashboard Overview</h4>
            <p class="text-muted mb-0 small">Welcome back! Here is a summary of ICT Center activity.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="login.html" class="btn btn-outline-brand btn-sm d-flex align-items-center gap-1 px-3">
                <i class="bi bi-box-arrow-in-right"></i>
                <span>Auth UI</span>
            </a>
            <button type="button" class="btn btn-brand btn-sm d-flex align-items-center gap-1 px-3" data-bs-toggle="modal"
                data-bs-target="#addStudentModal">
                <i class="bi bi-plus-lg"></i>
                <span>Add Student</span>
            </button>
        </div>
    </div>

    <!-- KPI Stat Cards -->
    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dash-card stat-card p-3 p-lg-4 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small fw-semibold">Total Students</span>
                        <h3 class="fw-bold mt-2 mb-1" id="totalStudentsCount">1,248</h3>
                        <span class="badge badge-soft-success rounded-pill px-2 py-1 small">
                            <i class="bi bi-arrow-up-short"></i>+12.5% this month
                        </span>
                    </div>
                    <div class="stat-icon stat-icon-brand">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dash-card stat-card p-3 p-lg-4 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small fw-semibold">Active Courses</span>
                        <h3 class="fw-bold mt-2 mb-1">24</h3>
                        <span class="badge badge-soft-brand rounded-pill px-2 py-1 small">
                            6 tracks running
                        </span>
                    </div>
                    <div class="stat-icon stat-icon-sky">
                        <i class="bi bi-laptop"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dash-card stat-card p-3 p-lg-4 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small fw-semibold">Attendance Rate</span>
                        <h3 class="fw-bold mt-2 mb-1">94.2%</h3>
                        <span class="badge badge-soft-success rounded-pill px-2 py-1 small">
                            <i class="bi bi-arrow-up-short"></i>+2.1% vs last week
                        </span>
                    </div>
                    <div class="stat-icon stat-icon-emerald">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dash-card stat-card p-3 p-lg-4 h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small fw-semibold">Pending Requests</span>
                        <h3 class="fw-bold mt-2 mb-1">18</h3>
                        <span class="badge badge-soft-warning rounded-pill px-2 py-1 small">
                            Needs review
                        </span>
                    </div>
                    <div class="stat-icon stat-icon-amber">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics & Course Progress -->
    <div id="analytics" class="row g-3 g-lg-4 mb-4">
        <div class="col-lg-8">
            <div class="dash-card p-3 p-lg-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-1">Monthly Enrollment Overview</h6>
                        <small class="text-muted">Student registrations across 2026</small>
                    </div>
                    <span class="badge badge-soft-brand px-3 py-2 rounded-pill">2026</span>
                </div>

                <div class="mini-bar-chart">
                    <div class="bar-col">
                        <div class="bar-track">
                            <div class="bar-fill" style="height: 54%;"></div>
                        </div>
                        <span class="bar-label">May</span>
                    </div>
                    <div class="bar-col">
                        <div class="bar-track">
                            <div class="bar-fill" style="height: 68%;"></div>
                        </div>
                        <span class="bar-label">Jun</span>
                    </div>
                    <div class="bar-col">
                        <div class="bar-track">
                            <div class="bar-fill" style="height: 61%;"></div>
                        </div>
                        <span class="bar-label">Jul</span>
                    </div>
                    <div class="bar-col">
                        <div class="bar-track">
                            <div class="bar-fill" style="height: 78%;"></div>
                        </div>
                        <span class="bar-label">Aug</span>
                    </div>
                    <div class="bar-col">
                        <div class="bar-track">
                            <div class="bar-fill" style="height: 72%;"></div>
                        </div>
                        <span class="bar-label">Sep</span>
                    </div>
                    <div class="bar-col">
                        <div class="bar-track">
                            <div class="bar-fill" style="height: 85%;"></div>
                        </div>
                        <span class="bar-label">Oct</span>
                    </div>
                    <div class="bar-col">
                        <div class="bar-track">
                            <div class="bar-fill" style="height: 79%;"></div>
                        </div>
                        <span class="bar-label">Nov</span>
                    </div>
                    <div class="bar-col">
                        <div class="bar-track">
                            <div class="bar-fill" style="height: 94%;"></div>
                        </div>
                        <span class="bar-label">Dec</span>
                    </div>
                </div>
            </div>
        </div>

        <div id="courses" class="col-lg-4">
            <div class="dash-card p-3 p-lg-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Popular Tracks</h6>
                    <a href="#registrations" class="small fw-semibold">View all</a>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Web Backend Development</span>
                        <span class="text-brand">86%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-brand" style="width: 86%;"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Python Programming</span>
                        <span class="text-brand">74%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-brand" style="width: 74%;"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>UI/UX &amp; Bootstrap Design</span>
                        <span class="text-brand">92%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-brand" style="width: 92%;"></div>
                    </div>
                </div>

                <div>
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span>Database &amp; Networking</span>
                        <span class="text-brand">65%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-brand" style="width: 65%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Registrations Table -->
    <div id="registrations" class="dash-card overflow-hidden">
        <div
            class="p-3 p-lg-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 border-bottom">
            <div>
                <h6 class="fw-bold mb-0">Recent Registrations</h6>
                <small class="text-muted">Latest students enrolled in ICT Center programs</small>
            </div>
            <div class="d-flex gap-2">
                <select id="statusFilter" class="form-select form-select-sm" style="width: auto;">
                    <option value="all" selected>All Status</option>
                    <option value="Active">Active</option>
                    <option value="Pending">Pending</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Schedule</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody id="studentTableBody">
                    <tr data-status="Active">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle" style="width: 34px; height: 34px; font-size: 0.78rem;">SD</div>
                                <div>
                                    <div class="fw-semibold">Sokha Dara</div>
                                    <div class="text-muted small">sokha.dara@ictcenter.edu</div>
                                </div>
                            </div>
                        </td>
                        <td>Web Backend</td>
                        <td>Mon - Fri (Evening)</td>
                        <td><span class="badge badge-soft-success rounded-pill px-3 py-1">Active</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light border"><i class="bi bi-eye"></i></button>
                        </td>
                    </tr>
                    <tr data-status="Pending">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle bg-info" style="width: 34px; height: 34px; font-size: 0.78rem;">
                                    VN</div>
                                <div>
                                    <div class="fw-semibold">Vanna Nita</div>
                                    <div class="text-muted small">vanna.nita@ictcenter.edu</div>
                                </div>
                            </div>
                        </td>
                        <td>Python Programming</td>
                        <td>Weekend</td>
                        <td><span class="badge badge-soft-warning rounded-pill px-3 py-1">Pending</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light border"><i class="bi bi-eye"></i></button>
                        </td>
                    </tr>
                    <tr data-status="Completed">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle bg-success"
                                    style="width: 34px; height: 34px; font-size: 0.78rem;">KR</div>
                                <div>
                                    <div class="fw-semibold">Kosal Rith</div>
                                    <div class="text-muted small">kosal.rith@ictcenter.edu</div>
                                </div>
                            </div>
                        </td>
                        <td>Bootstrap &amp; UI</td>
                        <td>Mon - Fri (Morning)</td>
                        <td><span class="badge badge-soft-brand rounded-pill px-3 py-1">Completed</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light border"><i class="bi bi-eye"></i></button>
                        </td>
                    </tr>
                    <tr data-status="Active">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle bg-secondary"
                                    style="width: 34px; height: 34px; font-size: 0.78rem;">MP</div>
                                <div>
                                    <div class="fw-semibold">Malis Pich</div>
                                    <div class="text-muted small">malis.pich@ictcenter.edu</div>
                                </div>
                            </div>
                        </td>
                        <td>Web Backend</td>
                        <td>Weekend</td>
                        <td><span class="badge badge-soft-success rounded-pill px-3 py-1">Active</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-light border"><i class="bi bi-eye"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    </main>
    </div>
    </div>

    <!-- Add Student Modal -->
    <div class="modal fade" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="addStudentModalLabel">Add New Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addStudentForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="studentName" class="form-label small fw-semibold">Full Name</label>
                            <input type="text" class="form-control" id="studentName" placeholder="e.g. Chan Pisey"
                                required />
                        </div>
                        <div class="mb-3">
                            <label for="studentEmail" class="form-label small fw-semibold">Email Address</label>
                            <input type="email" class="form-control" id="studentEmail"
                                placeholder="name@ictcenter.edu" required />
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="studentCourse" class="form-label small fw-semibold">Course</label>
                                <select class="form-select" id="studentCourse" required>
                                    <option value="Web Backend">Web Backend</option>
                                    <option value="Python Programming">Python Programming</option>
                                    <option value="Bootstrap & UI">Bootstrap &amp; UI</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="studentSchedule" class="form-label small fw-semibold">Schedule</label>
                                <select class="form-select" id="studentSchedule" required>
                                    <option value="Mon - Fri (Morning)">Mon - Fri (Morning)</option>
                                    <option value="Mon - Fri (Evening)">Mon - Fri (Evening)</option>
                                    <option value="Weekend">Weekend</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-brand">Save Student</button>
                    </div>
                </form>
            </div>
        </div>
    @endsection
