<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher - <?php echo $pageTitle ?? 'Dashboard'; ?> | Online Exam</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #0D8C4B;
            --secondary: #FD8807;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }
        
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #1e5631 0%, #0D8C4B 100%);
            color: white;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
        }
        
        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            border-left: 4px solid transparent;
        }
        
        .nav-link:hover, .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
            border-left-color: var(--secondary);
        }
        
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }
        
        .top-nav {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .content-area {
            padding: 30px;
        }
        
        .btn-teacher {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }
        
        .btn-teacher:hover {
            background: #0b7a3f;
            border-color: #0b7a3f;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h4><i class="fas fa-chalkboard-teacher"></i> Teacher Panel</h4>
            <small>Exam Management</small>
        </div>
        
        <div class="sidebar-menu mt-3">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'index.php' ? 'active' : ''; ?>" 
                       href="index.php">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'exams.php' ? 'active' : ''; ?>" 
                       href="exams.php">
                        <i class="fas fa-file-alt"></i> My Exams
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'create-exam.php' ? 'active' : ''; ?>" 
                       href="create-exam.php">
                        <i class="fas fa-plus-circle"></i> Create Exam
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo $currentPage == 'submissions.php' ? 'active' : ''; ?>" 
                       href="submissions.php">
                        <i class="fas fa-clipboard-check"></i> Submissions
                    </a>
                </li>
                <li class="nav-item">
    <a class="nav-link <?php echo $currentPage == 'settings.php' ? 'active' : ''; ?>" 
       href="settings.php">
        <i class="fas fa-cog"></i> Settings
    </a>
</li>
                <li class="nav-item mt-4">
                    <a class="nav-link" href="../logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navigation -->
        <nav class="top-nav">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><?php echo $pageTitle ?? 'Teacher Dashboard'; ?></h4>
                <div>
                    <span class="me-3">Welcome, <?php echo htmlspecialchars($auth->getUserName()); ?></span>
                    <a href="../logout.php" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                    </a>
                </div>
            </div>
        </nav>
        
        <!-- Dynamic Content -->
        <div class="content-area">
            <?php echo $content ?? 'No content provided'; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>