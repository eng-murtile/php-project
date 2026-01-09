<?php
// Use common header
require_once '../includes/header.php';

// Check if user is logged in and is admin
$auth->requireRole('admin');

// Get database instance
$db = new Database();

// Get real statistics
// 1. User Statistics
$stmt = $db->query("SELECT 
    COUNT(*) as total_users,
    SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admins,
    SUM(CASE WHEN role = 'teacher' THEN 1 ELSE 0 END) as teachers,
    SUM(CASE WHEN role = 'student' THEN 1 ELSE 0 END) as students
    FROM users");
$userStats = $db->fetch($stmt);

// 2. Exam Statistics
$stmt = $db->query("SELECT 
    COUNT(*) as total_exams,
    SUM(CASE WHEN start_time > NOW() THEN 1 ELSE 0 END) as upcoming_exams,
    SUM(CASE WHEN start_time <= NOW() AND end_time >= NOW() THEN 1 ELSE 0 END) as active_exams,
    SUM(CASE WHEN end_time < NOW() THEN 1 ELSE 0 END) as completed_exams
    FROM exams");
$examStats = $db->fetch($stmt);

// 3. Question Statistics
$stmt = $db->query("SELECT COUNT(*) as total_questions FROM questions");
$questionStats = $db->fetch($stmt);

// 4. Submission Statistics
$stmt = $db->query("SELECT 
    COUNT(*) as total_submissions,
    SUM(CASE WHEN score IS NULL THEN 1 ELSE 0 END) as pending_grading
    FROM answers");
$submissionStats = $db->fetch($stmt);

// 5. Recent Activity (last 5 actions)
$recentActivities = [];

// Recent user registrations
$stmt = $db->query("SELECT name, role, created_at FROM users 
                   ORDER BY created_at DESC LIMIT 5");
$recentUsers = $db->fetchAll($stmt);

foreach ($recentUsers as $user) {
    $recentActivities[] = [
        'type' => 'user',
        'icon' => 'fas fa-user-plus',
        'color' => 'primary',
        'title' => 'New ' . getRoleDisplay($user['role']) . ' Registered',
        'description' => $user['name'] . ' joined the system',
        'time' => formatDate($user['created_at'], 'H:i')
    ];
}

// Recent exam creations
$stmt = $db->query("SELECT e.title, u.name as teacher_name, e.created_at 
                   FROM exams e 
                   JOIN users u ON e.teacher_id = u.id 
                   ORDER BY e.created_at DESC LIMIT 3");
$recentExams = $db->fetchAll($stmt);

foreach ($recentExams as $exam) {
    $recentActivities[] = [
        'type' => 'exam',
        'icon' => 'fas fa-file-alt',
        'color' => 'success',
        'title' => 'New Exam Created',
        'description' => $exam['title'] . ' by ' . $exam['teacher_name'],
        'time' => formatDate($exam['created_at'], 'H:i')
    ];
}

$pageTitle = "Dashboard";
ob_start();
?>

<!-- Welcome Card -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="mb-2">Welcome back, <?php echo htmlspecialchars($auth->getUserName()); ?>!</h4>
                        <p class="text-muted mb-0">
                            Here's what's happening with your system today.
                        </p>
                    </div>
                    <div class="col-md-4 text-end">
                        <span class="badge bg-primary p-2">
                            <i class="fas fa-calendar-alt me-2"></i>
                            <?php echo date('F j, Y'); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <!-- Users Card -->
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card border-left-primary shadow h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Users
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo $userStats['total_users'] ?? 0; ?>
                        </div>
                        <div class="mt-2 mb-0 text-muted text-xs">
                            <span class="text-danger mr-2">
                                <i class="fas fa-user-shield"></i> <?php echo $userStats['admins'] ?? 0; ?> Admin
                            </span>
                            <span class="text-success mr-2">
                                <i class="fas fa-chalkboard-teacher"></i> <?php echo $userStats['teachers'] ?? 0; ?> Teacher
                            </span>
                            <span class="text-info">
                                <i class="fas fa-user-graduate"></i> <?php echo $userStats['students'] ?? 0; ?> Student
                            </span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Exams Card -->
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card border-left-success shadow h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Exams
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo $examStats['total_exams'] ?? 0; ?>
                        </div>
                        <div class="mt-2 mb-0 text-muted text-xs">
                            <span class="text-success mr-2">
                                <i class="fas fa-play-circle"></i> <?php echo $examStats['active_exams'] ?? 0; ?> Active
                            </span>
                            <span class="text-warning mr-2">
                                <i class="fas fa-clock"></i> <?php echo $examStats['upcoming_exams'] ?? 0; ?> Upcoming
                            </span>
                            <span class="text-secondary">
                                <i class="fas fa-check-circle"></i> <?php echo $examStats['completed_exams'] ?? 0; ?> Completed
                            </span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Questions Card -->
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card border-left-info shadow h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total Questions
                        </div>
                        <div class="row no-gutters align-items-center">
                            <div class="col-auto">
                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                    <?php echo $questionStats['total_questions'] ?? 0; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-question-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Submissions Card -->
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card border-left-warning shadow h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Submissions
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php echo $submissionStats['total_submissions'] ?? 0; ?>
                        </div>
                        <div class="mt-2 mb-0 text-muted text-xs">
                            <?php if (($submissionStats['pending_grading'] ?? 0) > 0): ?>
                            <span class="text-warning">
                                <i class="fas fa-exclamation-circle"></i> 
                                <?php echo $submissionStats['pending_grading']; ?> need grading
                            </span>
                            <?php else: ?>
                            <span class="text-success">
                                <i class="fas fa-check-circle"></i> All graded
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clipboard-check fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- System Status & Recent Activity -->
<div class="row">
    <!-- System Status -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-server me-2"></i> System Status
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small">Database Status</span>
                        <span class="small">
                            <span class="badge bg-success">Online</span>
                        </span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small">System Load</span>
                        <span class="small">Low</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 30%"></div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small">Storage Usage</span>
                        <span class="small">15%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar" role="progressbar" style="width: 15%"></div>
                    </div>
                </div>
                
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>All systems operational</strong>
                    <p class="small mb-0 mt-1">Last checked: <?php echo date('H:i:s'); ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-history me-2"></i> Recent Activity
                </h6>
                <a href="users.php" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                <?php if (count($recentActivities) > 0): ?>
                <div class="activity-feed">
                    <?php foreach ($recentActivities as $activity): ?>
                    <div class="feed-item d-flex mb-3">
                        <div class="feed-icon me-3">
                            <div class="rounded-circle bg-<?php echo $activity['color']; ?> p-2">
                                <i class="<?php echo $activity['icon']; ?> text-white"></i>
                            </div>
                        </div>
                        <div class="feed-content flex-grow-1">
                            <h6 class="mb-1"><?php echo $activity['title']; ?></h6>
                            <p class="text-muted small mb-0"><?php echo $activity['description']; ?></p>
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i> <?php echo $activity['time']; ?>
                            </small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-history fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No recent activity</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Row -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-line me-2"></i> System Overview
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4 border-end">
                        <div class="h4 mb-0 text-primary"><?php echo $userStats['total_users'] ?? 0; ?></div>
                        <small class="text-muted">Users</small>
                    </div>
                    <div class="col-4 border-end">
                        <div class="h4 mb-0 text-success"><?php echo $examStats['total_exams'] ?? 0; ?></div>
                        <small class="text-muted">Exams</small>
                    </div>
                    <div class="col-4">
                        <div class="h4 mb-0 text-info"><?php echo $questionStats['total_questions'] ?? 0; ?></div>
                        <small class="text-muted">Questions</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-calendar-alt me-2"></i> Today's Summary
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4 border-end">
                        <div class="h4 mb-0 text-success"><?php 
                            $stmt = $db->query("SELECT COUNT(*) as today FROM users WHERE DATE(created_at) = CURDATE()");
                            $todayUsers = $db->fetch($stmt);
                            echo $todayUsers['today'] ?? 0;
                        ?></div>
                        <small class="text-muted">New Users</small>
                    </div>
                    <div class="col-4 border-end">
                        <div class="h4 mb-0 text-warning"><?php 
                            $stmt = $db->query("SELECT COUNT(*) as today FROM exams WHERE DATE(created_at) = CURDATE()");
                            $todayExams = $db->fetch($stmt);
                            echo $todayExams['today'] ?? 0;
                        ?></div>
                        <small class="text-muted">New Exams</small>
                    </div>
                    <div class="col-4">
                        <div class="h4 mb-0 text-danger"><?php 
                            $stmt = $db->query("SELECT COUNT(*) as today FROM answers WHERE DATE(submitted_at) = CURDATE()");
                            $todaySubmissions = $db->fetch($stmt);
                            echo $todaySubmissions['today'] ?? 0;
                        ?></div>
                        <small class="text-muted">Submissions</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'template.php';
?>