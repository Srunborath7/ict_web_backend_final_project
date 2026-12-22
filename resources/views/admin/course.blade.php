@extends('layout.master')
@section('title', 'Courses | ICT Center')

@section('content')
 <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
      <h4 class="fw-bold mb-1">Courses</h4>
      <p class="text-muted mb-0 small">Organize and manage ICT Center courses.</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('dashboard') }}" class="btn btn-outline-brand btn-sm d-flex align-items-center gap-1 px-3">
        <i class="bi bi-arrow-left"></i>
        <span>Dashboard</span>
      </a>
      <button
        type="button"
        class="btn btn-brand btn-sm d-flex align-items-center gap-1 px-3"
        data-bs-toggle="modal"
        data-bs-target="#addCourseModal"
      >
        <i class="bi bi-plus-lg"></i>
        <span>Add Course</span>
      </button>
    </div>
  </div>
  <div class="row g-3 g-lg-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-4">
      <div class="dash-card stat-card p-3 p-lg-4 h-100">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="text-muted small fw-semibold">Total Courses</span>
            <h3 class="fw-bold mt-2 mb-1">{{ $courses->count() }}</h3>
            <span class="badge badge-soft-brand rounded-pill px-2 py-1 small">All tracks</span>
          </div>
          <div class="stat-icon stat-icon-brand">
            <i class="bi bi-journal-bookmark-fill"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-4">
      <div class="dash-card stat-card p-3 p-lg-4 h-100">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="text-muted small fw-semibold">Active Courses</span>
            <h3 class="fw-bold mt-2 mb-1">{{ $courses->where('status', 'Active')->count() }}</h3>
            <span class="badge badge-soft-success rounded-pill px-2 py-1 small">Published</span>
          </div>
          <div class="stat-icon stat-icon-emerald">
            <i class="bi bi-check2-circle"></i>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-4">
      <div class="dash-card stat-card p-3 p-lg-4 h-100">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <span class="text-muted small fw-semibold">Draft Courses</span>
            <h3 class="fw-bold mt-2 mb-1">{{ $courses->where('status', 'Draft')->count() }}</h3>
            <span class="badge badge-soft-warning rounded-pill px-2 py-1 small">Unpublished</span>
          </div>
          <div class="stat-icon stat-icon-amber">
            <i class="bi bi-file-earmark-text"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

   @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
      <ul class="mb-0 ps-3 small">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif
  <div class="table-responsive">
      <table class="table table-modern mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Course Name</th>
            <th>Slug</th>
            <th>Status</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody id="studentTableBody">
            @foreach($courses as $index => $course)
            <tr class="text-muted">
              <td>{{ $index + 1 }}</td>
              <td>{{ $course->name }}</td>
              <td>{{ $course->slug }}</td>
              <td>{{ $course->status ? 'Active' : 'Draft' }}</td>
              <td class="text-end">
                <button
                    type="button"
                    class="btn btn-sm btn-light border"
                    data-bs-toggle="modal"
                    data-bs-target="#editCourseModal-{{ $course->id }}"
                    aria-label="Edit {{ $course->name }}"
                  >
                    <i class="bi bi-pencil"></i>
                  </button>
                <form
                    action="{{ route('courses.destroy', $course->id) }}"
                    method="POST"
                    class="d-inline"
                    onsubmit="return confirm('Delete this course?');"
                  >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-light border text-danger" aria-label="Delete {{ $course->name }}">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
              </td>
            </tr>
            @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection

@section('modals')
  <!-- Add Course Modal -->
  <div class="modal fade" id="addCourseModal" tabindex="-1" aria-labelledby="addCourseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow rounded-4">
        <div class="modal-header border-bottom">
          <h5 class="modal-title fw-bold" id="addCourseModalLabel">Add New Course</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ route('courses.store') }}" method="POST">
          @csrf
          <div class="modal-body">
            <div class="mb-3">
              <label for="courseName" class="form-label small fw-semibold">Course Name</label>
              <input type="text" class="form-control" id="courseName" name="name" placeholder="e.g. Data Science" required />
            </div>
            <div>
              <label for="courseSlug" class="form-label small fw-semibold">Slug</label>
              <input type="text" class="form-control" id="courseSlug" name="slug" placeholder="e.g. data-science" required />
            </div>
            <div>
              <label for="courseStatus" class="form-label small fw-semibold">Status</label>
              <select class="form-select" id="courseStatus" name="status" required>
                <option value="1">Active</option>
                <option value="0">Draft</option>
              </select>
            </div>
          </div>
          <div class="modal-footer border-top">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-brand">Save Course</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  @foreach ($courses as $course)
    <div class="modal fade" id="editCourseModal-{{ $course->id }}" tabindex="-1" aria-labelledby="editCourseModalLabel-{{ $course->id }}" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
          <div class="modal-header border-bottom">
            <h5 class="modal-title fw-bold" id="editCourseModalLabel-{{ $course->id }}">Edit Course</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="{{ route('courses.update', $course->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
              <div class="mb-3">
                <label for="editCourseName-{{ $course->id }}" class="form-label small fw-semibold">Course Name</label>
                <input type="text" class="form-control" id="editCourseName-{{ $course->id }}" name="name" value="{{ $course->name }}" required />
              </div>
              <div class="mb-3">
                <label for="editCourseDescription-{{ $course->id }}" class="form-label small fw-semibold">Slug</label>
                <textarea class="form-control" id="editCourseDescription-{{ $course->id }}" name="slug" rows="2">{{ $course->slug }}</textarea>
              </div>
              <div>
                <label for="editCourseStatus-{{ $course->id }}" class="form-label small fw-semibold">Status</label>
                <select class="form-select" id="editCourseStatus-{{ $course->id }}" name="status" required>
                  <option value="1" {{ $course->status === '1' ? 'selected' : '' }}>Active</option>
                  <option value="0" {{ $course->status === '0' ? 'selected' : '' }}>Draft</option>
                </select>
              </div>
            </div>
            <div class="modal-footer border-top">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-brand">Update Course</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endforeach