@extends('layouts.app')

@section('title', 'Add Student - EduManage')

@section('content')
<div class="container-fluid px-0" style="max-width: 800px; margin: 0 auto;">
    <!-- Page Header -->
    <div class="mb-4">
        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Directory
        </a>
        <h3 class="fw-bold mb-1">Add Student</h3>
        <p class="text-muted mb-0">Fill in the form to register a new student in the system.</p>
    </div>

    <!-- Form Card -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <!-- Photo Upload Section (Bonus) -->
                    <div class="col-12 text-center mb-4">
                        <label class="form-label d-block text-muted font-weight-medium">Profile Photo</label>
                        <div class="d-inline-block position-relative mb-2">
                            <div class="avatar-lg bg-light d-flex align-items-center justify-content-center text-muted rounded-circle" id="imagePreview">
                                <i class="fa-solid fa-user"></i>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center">
                            <div class="col-md-6">
                                <input type="file" name="photo" id="photoInput" class="form-control form-control-sm @error('photo') is-invalid @enderror" accept="image/*">
                                <div class="form-text text-muted small">JPG, PNG, JPEG or GIF. Max size: 2MB.</div>
                                @error('photo')
                                    <span class="invalid-feedback d-block text-center" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="mb-4" style="border-color: var(--border-color);">

                    <!-- Student ID -->
                    <div class="col-md-6 mb-3">
                        <label for="student_id" class="form-label font-weight-semibold">Student ID <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('student_id') is-invalid @enderror" id="student_id" name="student_id" value="{{ old('student_id') }}" placeholder="e.g. STU-1001" required>
                        @error('student_id')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Name -->
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label font-weight-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Jane Doe" required>
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label font-weight-semibold">Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="e.g. jane.doe@example.com" required>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label font-weight-semibold">Phone Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Numbers only (e.g. 9876543210)" required>
                        @error('phone')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Gender -->
                    <div class="col-md-6 mb-3">
                        <label for="gender" class="form-label font-weight-semibold">Gender <span class="text-danger">*</span></label>
                        <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                            <option value="" disabled {{ old('gender') === null ? 'selected' : '' }}>Select Gender</option>
                            <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ old('gender') === 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Date of Birth -->
                    <div class="col-md-6 mb-3">
                        <label for="dob" class="form-label font-weight-semibold">Date of Birth <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('dob') is-invalid @enderror" id="dob" name="dob" value="{{ old('dob') }}" required>
                        @error('dob')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Course -->
                    <div class="col-12 mb-3">
                        <label for="course" class="form-label font-weight-semibold">Course <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('course') is-invalid @enderror" id="course" name="course" value="{{ old('course') }}" placeholder="e.g. B.Sc. Computer Science" required>
                        @error('course')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div class="col-12 mb-4">
                        <label for="address" class="form-label font-weight-semibold">Residential Address <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3" placeholder="Full street address, city, state, postal code" required>{{ old('address') }}</textarea>
                        @error('address')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Submit Button Actions -->
                <div class="d-flex justify-content-end gap-2 border-top pt-3" style="border-color: var(--border-color) !important;">
                    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="fa-solid fa-save"></i> Save Student
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const photoInput = document.getElementById('photoInput');
        const imagePreview = document.getElementById('imagePreview');

        photoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    imagePreview.innerHTML = `<img src="${e.target.result}" style="width:100%; height:100%; object-fit:cover; border-radius:50%;" />`;
                }
                reader.readAsDataURL(file);
            } else {
                imagePreview.innerHTML = `<i class="fa-solid fa-user"></i>`;
            }
        });
    });
</script>
@endsection
