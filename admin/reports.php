<?php
require_once '../includes/header.php';
$auth->requireRole('admin');

$db = new Database();

// Get report data
// 1. User growth (last 7 days)
$stmt = $db->query("SELECT 
    DATE(created_at) as date,
    COUNT(*) as count,
    SUM(CASE WHEN role = 'teacher' THEN 1 ELSE 0 END) as teachers,
    SUM(CASE WHEN role = 'student' THEN 1 ELSE 0 END) as students
    FROM users 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
    ORDER BY date DESC");
$userGrowth = $db->fetchAll($stmt);

// 2. Exam statistics
$stmt = $db->query("SELECT 
    u.name as teacher_name,
    COUNT(e.id) as exam_count,
    COUNT(q.id) as question_count,
    COUNT(DISTINCT a.student_id) as student_count
    FROM exams e
    JOIN users u ON e.teacher_id = u.id
    LEFT JOIN questions q ON e.id = q.exam_id
    LEFT JOIN answers a ON q.id = a.question_id
    GROUP BY e.teacher_id
    ORDER BY exam_count DESC");
$examStats = $db->fetchAll($stmt);

// 3. System summary
$stmt = $db->query("SELECT 
    (SELECT COUNT(*) FROM users) as total_users,
    (SELECT COUNT(*) FROM exams) as total_exams,
    (SELECT COUNT(*) FROM questions) as total_questions,
    (SELECT COUNT(*) FROM answers) as total_submissions");
$systemSummary = $db->fetch($stmt);

// 4. Active exams
$stmt = $db->query("SELECT 
    e.title,
    u.name as teacher_name,
    e.start_time,
    e.end_time,
    COUNT(DISTINCT a.student_id) as participants
    FROM exams e
    JOIN users u ON e.teacher_id = u.id
    LEFT JOIN questions q ON e.id = q.exam_id
    LEFT JOIN answers a ON q.id = a.question_id
    WHERE e.start_time <= NOW() AND e.end_time >= NOW()
    GROUP BY e.id
    ORDER BY e.end_time ASC");
$activeExams = $db->fetchAll($stmt);

$pageTitle = "Reports & Analytics";
ob_start();
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i> System Reports & Analytics</h5>
    </div>
    <div class="card-body">
        <!-- System Summary -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <h3 class="text-primary"><?php echo $systemSummary['total_users'] ?? 0; ?></h3>
                        <p class="text-muted mb-0">Total Users</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <h3 class="text-success"><?php echo $systemSummary['total_exams'] ?? 0; ?></h3>
                        <p class="text-muted mb-0">Total Exams</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card border-info">
                    <div class="card-body text-center">
                        <h3 class="text-info"><?php echo $systemSummary['total_questions'] ?? 0; ?></h3>
                        <p class="text-muted mb-0">Total Questions</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <h3 class="text-warning"><?php echo $systemSummary['total_submissions'] ?? 0; ?></h3>
                        <p class="text-muted mb-0">Total Submissions</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- User Growth Report -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-users me-2"></i> User Growth (Last 7 Days)</h6>
            </div>
            <div class="card-body">
                <?php if (count($userGrowth) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Total New Users</th>
                                <th>Teachers</th>
                                <th>Students</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($userGrowth as $growth): ?>
                            <tr>
                                <td><?php echo formatDate($growth['date'], 'M d, Y'); ?></td>
                                <td><strong><?php echo $growth['count']; ?></strong></td>
                                <td><span class="badge bg-success"><?php echo $growth['teachers']; ?></span></td>
                                <td><span class="badge bg-info"><?php echo $growth['students']; ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No user growth data for the past 7 days</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Teacher Exam Statistics -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-chalkboard-teacher me-2"></i> Teacher Performance</h6>
            </div>
            <div class="card-body">
                <?php if (count($examStats) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Teacher</th>
                                <th>Exams Created</th>
                                <th>Total Questions</th>
                                <th>Students Participated</th>
                                <th>Avg. Questions/Exam</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($examStats as $stat): 
                                $avgQuestions = $stat['exam_count'] > 0 ? round($stat['question_count'] / $stat['exam_count'], 1) : 0;
                            ?>
                            <tr>
                                <td><strong><?php echo sanitize($stat['teacher_name']); ?></strong></td>
                                <td><span class="badge bg-primary"><?php echo $stat['exam_count']; ?></span></td>
                                <td><?php echo $stat['question_count']; ?></td>
                                <td><span class="badge bg-info"><?php echo $stat['student_count']; ?></span></td>
                                <td>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: <?php echo min(100, $avgQuestions * 10); ?>%">
                                        </div>
                                    </div>
                                    <small class="text-muted"><?php echo $avgQuestions; ?></small>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-chalkboard-teacher fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No exam statistics available</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Active Exams -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-play-circle me-2"></i> Currently Active Exams</h6>
            </div>
            <div class="card-body">
                <?php if (count($activeExams) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Exam Title</th>
                                <th>Teacher</th>
                                <th>End Time</th>
                                <th>Participants</th>
                                <th>Time Remaining</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($activeExams as $exam): 
                                $endTime = strtotime($exam['end_time']);
                                $now = time();
                                $remaining = $endTime - $now;
                                $hours = floor($remaining / 3600);
                                $minutes = floor(($remaining % 3600) / 60);
                                
                                if ($remaining <= 0) {
                                    $status = 'Ended';
                                    $badge = 'secondary';
                                } elseif ($hours < 1) {
                                    $status = 'Ending soon';
                                    $badge = 'danger';
                                } elseif ($hours < 24) {
                                    $status = 'Today';
                                    $badge = 'warning';
                                } else {
                                    $status = 'Active';
                                    $badge = 'success';
                                }
                            ?>
                            <tr>
                                <td><strong><?php echo sanitize($exam['title']); ?></strong></td>
                                <td><?php echo sanitize($exam['teacher_name']); ?></td>
                                <td><?php echo formatDate($exam['end_time'], 'M d, H:i'); ?></td>
                                <td><span class="badge bg-info"><?php echo $exam['participants']; ?></span></td>
                                <td>
                                    <span class="badge bg-<?php echo $badge; ?>">
                                        <?php if ($remaining > 0): ?>
                                            <?php echo $hours > 0 ? $hours . 'h ' : ''; ?><?php echo $minutes; ?>m
                                        <?php else: ?>
                                            Ended
                                        <?php endif; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No active exams at the moment</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Report Actions -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-file-export fa-2x text-primary mb-3"></i>
                        <h6>Export Reports</h6>
                        <p class="small text-muted">Export data as CSV or PDF</p>
                        <button class="btn btn-outline-primary btn-sm" disabled>Coming Soon</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-pie fa-2x text-success mb-3"></i>
                        <h6>Advanced Analytics</h6>
                        <p class="small text-muted">Detailed charts and graphs</p>
                        <button class="btn btn-outline-success btn-sm" disabled>Coming Soon</button>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-bell fa-2x text-warning mb-3"></i>
                        <h6>Alerts & Notifications</h6>
                        <p class="small text-muted">System alerts and reports</p>
                        <button class="btn btn-outline-warning btn-sm" disabled>Coming Soon</button>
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