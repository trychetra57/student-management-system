<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Management System</title>
    <!-- Google Fonts for Modern Typography -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar glass-panel">
        <div class="logo">
            <i class="ph-fill ph-graduation-cap"></i>
            <span>EduSync</span>
        </div>
        
        <nav class="nav-menu">
            <a href="#" class="nav-item active">
                <i class="ph ph-squares-four"></i> Dashboard
            </a>
            <a href="#" class="nav-item">
                <i class="ph ph-users"></i> Students
            </a>
            <a href="#" class="nav-item">
                <i class="ph ph-books"></i> Courses
            </a>
            <a href="#" class="nav-item">
                <i class="ph ph-calendar-check"></i> Attendance
            </a>
            <a href="#" class="nav-item">
                <i class="ph ph-exam"></i> Grades
            </a>
            <a href="#" class="nav-item">
                <i class="ph ph-gear"></i> Settings
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <header class="header animate-fade-in stagger-1">
            <div>
                <h1 style="font-family: 'Outfit', sans-serif;">Overview Dashboard</h1>
                <p style="color: var(--text-muted);">Welcome back, Administrator.</p>
            </div>
            
            <div style="display: flex; gap: 1rem; align-items: center;">
                <div class="glass-panel" style="padding: 0.5rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; cursor: pointer;">
                    <i class="ph ph-bell" style="font-size: 1.25rem;"></i>
                </div>
                <div class="glass-panel" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.5rem 1rem; border-radius: 99px;">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=4F46E5&color=fff" alt="Admin" style="width: 32px; height: 32px; border-radius: 50%;">
                    <span style="font-weight: 600;">Admin</span>
                </div>
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="dashboard-grid animate-fade-in stagger-2">
            <div class="stat-card glass-panel">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3>Total Students</h3>
                    <i class="ph ph-users" style="color: var(--primary-light); font-size: 1.5rem;"></i>
                </div>
                <div class="value">{{ number_format($totalStudents ?? 0) }}</div>
                <p style="font-size: 0.875rem; color: var(--success); display: flex; align-items: center; gap: 0.25rem;">
                    <i class="ph ph-trend-up"></i> +12% this semester
                </p>
            </div>

            <div class="stat-card glass-panel">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3>Active Courses</h3>
                    <i class="ph ph-books" style="color: var(--secondary-light); font-size: 1.5rem;"></i>
                </div>
                <div class="value">{{ number_format($activeCourses ?? 0) }}</div>
                <p style="font-size: 0.875rem; color: var(--text-muted); display: flex; align-items: center; gap: 0.25rem;">
                    Across 8 departments
                </p>
            </div>

            <div class="stat-card glass-panel">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h3>Avg. Attendance</h3>
                    <i class="ph ph-calendar-check" style="color: var(--success); font-size: 1.5rem;"></i>
                </div>
                <div class="value">94%</div>
                <p style="font-size: 0.875rem; color: var(--warning); display: flex; align-items: center; gap: 0.25rem;">
                    <i class="ph ph-trend-down"></i> -2% from last week
                </p>
            </div>
        </div>

        <!-- Recent Students Table -->
        <div class="data-table-container glass-panel animate-fade-in stagger-3">
            <div class="table-header">
                <h2>Recently Enrolled Students</h2>
                <button class="btn"><i class="ph ph-plus"></i> Add Student</button>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Enrollment Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students ?? [] as $student)
                    <tr>
                        <td style="font-weight: 600;">{{ $student->student_id }}</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=random&color=fff" alt="{{ $student->name }}" style="width: 32px; height: 32px; border-radius: 50%;">
                                {{ $student->name }}
                            </div>
                        </td>
                        <td>{{ $student->course }}</td>
                        <td>{{ \Carbon\Carbon::parse($student->enrollment_date)->format('M d, Y') }}</td>
                        <td>
                            <span class="badge {{ $student->status === 'Active' ? 'badge-success' : ($student->status === 'Pending' ? 'badge-warning' : 'badge-danger') }}">
                                {{ $student->status }}
                            </span>
                        </td>
                        <td><i class="ph ph-dots-three" style="font-size: 1.5rem; cursor: pointer;"></i></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 2rem;">No students found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <script>
        // Simple micro-interaction for nav items
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelectorAll('.nav-item').forEach(nav => nav.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>
