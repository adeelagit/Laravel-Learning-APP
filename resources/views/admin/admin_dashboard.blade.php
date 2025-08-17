@extends('admin.dashboard')

@section('content')
<div class="container-fluid mt-3">
    <!-- Greeting -->
    <div class="mb-2">
        <h2> {{ Auth::user()->name }}</h2>
        <p>Welcome to the Admin Dashboard</p>
    </div>

    <div class="row">
        <!-- Student Card -->
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Students</h5>
                    <p class="card-text display-4">{{ $studentCount }}</p>
                </div>
            </div>
        </div>

        <!-- Lessons Card -->
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Lessons</h5>
                    <p class="card-text display-4">{{ $lessonCount }}</p>
                </div>
            </div>
        </div>

        <!-- Grades Card -->
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Grades</h5>
                    <p class="card-text display-4">{{ $gradeCount }}</p>
                </div>
            </div>
        </div>

        <!-- Feedbacks Card -->
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title">Feedbacks</h5>
                    <p class="card-text display-4">{{ $feedbackCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">Students per Grade</div>
                <div class="card-body">
                    <canvas id="studentsPerGradeChart"></canvas>
                </div>
            </div>
        </div>
        <!-- Add more charts here if needed -->
    </div>

</div>
@endsection

@section('customJs')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('studentsPerGradeChart').getContext('2d');
    const studentsPerGradeChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($studentsPerGrade->pluck('grade')) !!},
            datasets: [{
                label: 'Students',
                data: {!! json_encode($studentsPerGrade->pluck('total')) !!},
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endsection
