@extends('layouts.app')

@section('title', 'Students Directory - EduManage')

@section('content')
<div class="container-fluid px-0">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
        <div>
            <h3 class="mb-1 fw-bold">Students Directory</h3>
            <p class="text-muted mb-0">Manage, search, and update students enrolled in the system.</p>
        </div>
        <div>
            <a href="{{ route('students.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
                <i class="fa-solid fa-user-plus"></i> Add New Student
            </a>
        </div>
    </div>

    <!-- Table Card Container -->
    <div class="card shadow-sm border-0">
        <!-- Search & Filter Controls -->
        <div class="card-header bg-transparent py-3">
            <form action="{{ route('students.index') }}" method="GET" class="row g-3 align-items-center justify-content-between">
                <div class="col-12 col-md-5">
                    <div class="input-group shadow-sm-hover">
                        <span class="input-group-text" style="background-color: var(--bg-color); border: 1px solid var(--border-color); color: var(--text-color);">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Search by name, course, or ID...">
                        @if($search)
                            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary d-flex align-items-center" type="button" title="Clear Search">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        @endif
                        <button class="btn btn-primary px-3" type="submit">Search</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Student Listing Table -->
        <div class="card-body px-0 py-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4 text-center" style="width: 70px;">S.No</th>
                            <th style="width: 80px;">Photo</th>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Gender</th>
                            <th>DOB</th>
                            <th>Course</th>
                            <th class="pe-4 text-end" style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $index => $student)
                            <tr>
                                <!-- Calculate global serial number across pages -->
                                <td class="ps-4 text-center fw-medium text-muted">
                                    {{ ($students->currentPage() - 1) * $students->perPage() + $loop->iteration }}
                                </td>
                                <td>
                                    <div class="avatar-circle">
                                        @if($student->photo)
                                            <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $student->name }}">
                                        @else
                                            {{ strtoupper(substr($student->name, 0, 1)) }}
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary border fw-medium px-2 py-1">{{ $student->student_id }}</span>
                                </td>
                                <td class="fw-semibold">{{ $student->name }}</td>
                                <td>{{ $student->email }}</td>
                                <td>{{ $student->phone }}</td>
                                <td>
                                    @if($student->gender == 'Male')
                                        <span class="badge bg-info-subtle text-info border fw-normal px-2 py-1"><i class="fa-solid fa-mars me-1"></i>Male</span>
                                    @elseif($student->gender == 'Female')
                                        <span class="badge bg-danger-subtle text-danger border fw-normal px-2 py-1"><i class="fa-solid fa-venus me-1"></i>Female</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary border fw-normal px-2 py-1"><i class="fa-solid fa-genderless me-1"></i>Other</span>
                                    @endif
                                </td>
                                <td class="text-muted small">
                                    {{ $student->dob ? $student->dob->format('d M, Y') : 'N/A' }}
                                </td>
                                <td>{{ $student->course }}</td>
                                <td class="pe-4 text-end">
                                    <div class="d-inline-flex gap-2">
                                        <!-- Edit button -->
                                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Student">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <!-- Delete button triggers JS confirmation modal -->
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-id="{{ $student->id }}" data-name="{{ $student->name }}" title="Delete Student">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5">
                                    <i class="fa-solid fa-users-slash fs-1 text-muted mb-3 opacity-50"></i>
                                    <p class="text-muted mb-0">No students matching your search criteria were found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Custom Pagination Links Footer -->
        <div class="card-footer bg-transparent py-3 border-0 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
            <div class="text-muted small">
                Showing {{ $students->firstItem() ?? 0 }} to {{ $students->lastItem() ?? 0 }} of {{ $students->total() }} students
            </div>
            <div>
                {{ $students->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color: var(--card-bg); border: 1px solid var(--border-color);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="deleteConfirmModalLabel">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="fs-1 text-danger">
                        <i class="fa-solid fa-circle-exclamation"></i>
                    </div>
                    <div>
                        <p class="mb-1">Are you sure you want to delete <strong id="student-to-delete-name"></strong>?</p>
                        <p class="text-muted small mb-0">This action cannot be undone and will permanently delete the student file.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="#" id="delete-confirm-btn" class="btn btn-danger px-3">Yes, Delete</a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Find all delete buttons
        const deleteButtons = document.querySelectorAll('.btn-delete');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
        const deleteConfirmBtn = document.getElementById('delete-confirm-btn');
        const deleteStudentName = document.getElementById('student-to-delete-name');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const studentId = this.getAttribute('data-id');
                const studentName = this.getAttribute('data-name');
                
                // Set student name in modal
                deleteStudentName.textContent = studentName;
                
                // Set the URL link dynamically for GET /students/delete/{id}
                deleteConfirmBtn.setAttribute('href', `/students/delete/${studentId}`);
                
                // Show modal
                deleteModal.show();
            });
        });
    });
</script>
@endsection
