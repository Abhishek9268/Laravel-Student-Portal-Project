@extends('layouts.app')

@section('title', 'Dashboard - EduManage')

@section('content')
<div class="container-fluid px-0">
    <!-- Page Title -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1 fw-bold">Dashboard</h3>
            <p class="text-muted mb-0">Overview and analytical insights of the student database.</p>
        </div>
        <div>
            <a href="{{ route('students.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
                <i class="fa-solid fa-user-plus"></i> Add New Student
            </a>
        </div>
    </div>

    <!-- Statistics Cards Grid -->
    <div class="row">
        <!-- Card 1: Total Students -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 py-2 border-0 border-start border-primary border-4 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted text-uppercase small fw-bold">Total Students</span>
                            <h2 class="fw-bold mb-0 mt-1">{{ $totalStudents }}</h2>
                        </div>
                        <div class="fs-1 text-primary opacity-50">
                            <i class="fa-solid fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Male Students -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 py-2 border-0 border-start border-info border-4 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted text-uppercase small fw-bold">Male Students</span>
                            <h2 class="fw-bold mb-0 mt-1">{{ $maleStudents }}</h2>
                        </div>
                        <div class="fs-1 text-info opacity-50">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3: Female Students -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 py-2 border-0 border-start border-danger border-4 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted text-uppercase small fw-bold">Female Students</span>
                            <h2 class="fw-bold mb-0 mt-1">{{ $femaleStudents }}</h2>
                        </div>
                        <div class="fs-1 text-danger opacity-50">
                            <i class="fa-solid fa-user-nurse"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 4: Recently Added -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100 py-2 border-0 border-start border-success border-4 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted text-uppercase small fw-bold">New This Month</span>
                            <h2 class="fw-bold mb-0 mt-1">{{ count($recentStudents) }}</h2>
                        </div>
                        <div class="fs-1 text-success opacity-50">
                            <i class="fa-solid fa-user-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Tables Section -->
    <div class="row mt-4">
        <!-- Course Analytics Chart (Bonus Feature) -->
        <div class="col-12 col-lg-5 col-xl-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-transparent py-3 d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0 fw-semibold">Course Distribution</h5>
                    <i class="fa-solid fa-chart-pie text-muted"></i>
                </div>
                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                    @if(count($courses) > 0)
                        <div style="position: relative; height:250px; width:100%">
                            <canvas id="courseChart"></canvas>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fa-solid fa-chart-bar fs-1 text-muted mb-3 opacity-50"></i>
                            <p class="text-muted">No student course data available to render charts.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recently Enrolled Students List -->
        <div class="col-12 col-lg-7 col-xl-8 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-header bg-transparent py-3 d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0 fw-semibold">Recently Added Students</h5>
                    <a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-primary fw-medium text-decoration-none">View All</a>
                </div>
                <div class="card-body px-0 py-2">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Student</th>
                                    <th>Student ID</th>
                                    <th>Course</th>
                                    <th>Phone</th>
                                    <th class="pe-4">Date Added</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentStudents as $student)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-circle">
                                                    @if($student->photo)
                                                        <img src="{{ asset('storage/' . $student->photo) }}" alt="{{ $student->name }}">
                                                    @else
                                                        {{ strtoupper(substr($student->name, 0, 1)) }}
                                                    @endif
                                                </div>
                                                <div>
                                                    <span class="fw-semibold d-block text-truncate" style="max-width: 140px;">{{ $student->name }}</span>
                                                    <span class="text-muted small d-block text-truncate" style="max-width: 140px;">{{ $student->email }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary-subtle text-secondary border fw-medium px-2 py-1">{{ $student->student_id }}</span>
                                        </td>
                                        <td>{{ $student->course }}</td>
                                        <td>{{ $student->phone }}</td>
                                        <td class="pe-4 text-muted small">{{ $student->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <i class="fa-solid fa-user-minus fs-1 text-muted mb-3 opacity-50"></i>
                                            <p class="text-muted mb-0">No students recorded yet.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@if(count($courses) > 0)
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('courseChart').getContext('2d');
            
            // Get CSS variable color of primary accent
            const primaryAccent = getComputedStyle(document.documentElement).getPropertyValue('--primary-accent').trim() || '#3b82f6';
            
            const chartData = {
                labels: {!! json_encode($courses) !!},
                datasets: [{
                    data: {!! json_encode($studentCounts) !!},
                    backgroundColor: [
                        '#3b82f6', // primary blue
                        '#10b981', // green
                        '#f59e0b', // orange
                        '#ef4444', // red
                        '#8b5cf6', // purple
                        '#ec4899', // pink
                        '#14b8a6', // teal
                    ],
                    borderWidth: 1,
                    borderColor: 'transparent'
                }]
            };

            const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
            const textMuted = isDark ? '#94a3b8' : '#6c757d';

            const courseChart = new Chart(ctx, {
                type: 'doughnut',
                data: chartData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: textMuted,
                                boxWidth: 12,
                                font: {
                                    family: "'Outfit', sans-serif",
                                    size: 11
                                }
                            }
                        }
                    },
                    cutout: '65%'
                }
            });

            // Adjust chart color if theme changes
            const observer = new MutationObserver((mutations) => {
                mutations.forEach((mutation) => {
                    if (mutation.attributeName === 'data-bs-theme') {
                        const updatedTheme = document.documentElement.getAttribute('data-bs-theme');
                        const updatedMuted = updatedTheme === 'dark' ? '#94a3b8' : '#6c757d';
                        courseChart.options.plugins.legend.labels.color = updatedMuted;
                        courseChart.update();
                    }
                });
            });
            observer.observe(document.documentElement, { attributes: true });
        });
    </script>
@endif
@endsection
