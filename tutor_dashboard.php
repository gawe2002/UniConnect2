<?php
session_start();
if (!isset($_SESSION['tutor_name'])) {
    header("Location: tutor_login.html");
}

// Sample data for dashboard (in a real app, this would come from a database)
$courses = [
    ["id" => 1, "name" => "Introduction to Computer Science", "students" => 24, "status" => "active"],
    ["id" => 2, "name" => "Calculus I", "students" => 18, "status" => "active"],
    ["id" => 3, "name" => "Organic Chemistry", "students" => 12, "status" => "active"],
    ["id" => 4, "name" => "Physics Fundamentals", "students" => 15, "status" => "pending"],
];

$upcomingSessions = [
    ["id" => 1, "course" => "Calculus I", "date" => "2023-11-15", "time" => "14:00", "duration" => "60 min", "students" => 3],
    ["id" => 2, "course" => "Computer Science", "date" => "2023-11-16", "time" => "10:30", "duration" => "90 min", "students" => 5],
    ["id" => 3, "course" => "Organic Chemistry", "date" => "2023-11-17", "time" => "16:00", "duration" => "60 min", "students" => 2],
];

$announcements = [
    ["id" => 1, "title" => "System Maintenance", "content" => "The platform will undergo maintenance on Sunday, 3 AM to 6 AM.", "date" => "2023-11-10"],
    ["id" => 2, "title" => "New Features Added", "content" => "Check out the new assignment grading system in your dashboard.", "date" => "2023-11-08"],
    ["id" => 3, "title" => "Upcoming Training", "content" => "Join our webinar on advanced tutoring techniques next Friday.", "date" => "2023-11-05"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tutor Dashboard | UniConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --accent: #4cc9f0;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #4ade80;
            --warning: #f59e0b;
            --danger: #ef4444;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --border-radius: 10px;
            --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        body {
            background-color: #f5f7fb;
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, var(--primary), var(--secondary));
            color: white;
            padding: 25px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: var(--transition);
            z-index: 100;
        }

        .logo {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 25px;
        }

        .logo h2 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .logo span {
            color: var(--accent);
        }

        .nav-links {
            list-style: none;
            padding: 0 20px;
        }

        .nav-links li {
            margin-bottom: 10px;
        }

        .nav-links a {
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }

        .nav-links a i {
            margin-right: 12px;
            font-size: 1.2rem;
            width: 25px;
            text-align: center;
        }

        .nav-links a:hover, .nav-links a.active {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 25px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 25px;
            border-bottom: 1px solid var(--light-gray);
            margin-bottom: 30px;
        }

        .header h1 {
            color: var(--dark);
            font-size: 1.8rem;
        }

        .welcome-message {
            color: var(--gray);
            font-size: 1rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .profile-img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background-color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .logout-btn {
            background-color: var(--danger);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: var(--border-radius);
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
        }

        .logout-btn:hover {
            background-color: #dc2626;
            transform: translateY(-2px);
        }

        /* Dashboard Cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
        }

        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .card-icon.courses { background-color: var(--primary); }
        .card-icon.students { background-color: var(--success); }
        .card-icon.sessions { background-color: var(--accent); }
        .card-icon.rating { background-color: var(--warning); }

        .card-value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .card-text {
            color: var(--gray);
            font-size: 0.9rem;
        }

        /* Section Styles */
        .section {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--box-shadow);
            margin-bottom: 30px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--dark);
        }

        .view-all {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .view-all:hover {
            color: var(--secondary);
        }

        /* Table Styles */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 15px;
            background-color: var(--light);
            color: var(--dark);
            font-weight: 600;
            border-bottom: 2px solid var(--light-gray);
        }

        td {
            padding: 15px;
            border-bottom: 1px solid var(--light-gray);
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status.active {
            background-color: #dcfce7;
            color: #166534;
        }

        .status.pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .btn {
            padding: 8px 15px;
            border-radius: var(--border-radius);
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-block;
            text-align: center;
            font-size: 0.9rem;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary);
        }

        .btn-outline {
            background-color: transparent;
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .btn-outline:hover {
            background-color: var(--primary);
            color: white;
        }

        /* Announcements */
        .announcement-item {
            padding: 15px 0;
            border-bottom: 1px solid var(--light-gray);
        }

        .announcement-item:last-child {
            border-bottom: none;
        }

        .announcement-title {
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--dark);
        }

        .announcement-date {
            font-size: 0.85rem;
            color: var(--gray);
            margin-top: 8px;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 20px;
            color: var(--gray);
            font-size: 0.9rem;
            border-top: 1px solid var(--light-gray);
            margin-top: 30px;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
                padding: 25px 0;
            }
            
            .sidebar .logo h2 {
                display: none;
            }
            
            .nav-links a span {
                display: none;
            }
            
            .nav-links a i {
                margin-right: 0;
                font-size: 1.4rem;
            }
            
            .main-content {
                margin-left: 70px;
            }
        }

        @media (max-width: 768px) {
            .dashboard-cards {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .user-info {
                width: 100%;
                justify-content: space-between;
            }
        }

        @media (max-width: 576px) {
            .main-content {
                padding: 15px;
            }
            
            .section, .card {
                padding: 20px;
            }
            
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <h2>Uni<span>Connect</span></h2>
            </div>
            <ul class="nav-links">
                <li><a href="#" class="active"><i class="fas fa-home"></i> <span>Dashboard</span></a></li>
                <li><a href="#"><i class="fas fa-book-open"></i> <span>My Courses</span></a></li>
                <li><a href="#"><i class="fas fa-calendar-alt"></i> <span>Sessions</span></a></li>
                <li><a href="#"><i class="fas fa-users"></i> <span>Students</span></a></li>
                <li><a href="#"><i class="fas fa-tasks"></i> <span>Assignments</span></a></li>
                <li><a href="#"><i class="fas fa-chart-line"></i> <span>Analytics</span></a></li>
                <li><a href="#"><i class="fas fa-cog"></i> <span>Settings</span></a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="header">
                <div>
                    <h1>Hello, <?php echo $_SESSION['tutor_name']; ?>! 👋</h1>
                    <p class="welcome-message">Welcome to your UniConnect Tutor Dashboard</p>
                </div>
                <div class="user-info">
                    <div class="profile-img">
                        <?php 
                            // Display initials from tutor name
                            $nameParts = explode(' ', $_SESSION['tutor_name']);
                            $initials = '';
                            foreach ($nameParts as $part) {
                                $initials .= strtoupper(substr($part, 0, 1));
                            }
                            echo substr($initials, 0, 2);
                        ?>
                    </div>
                    <a href="tutor_signin.html" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </header>

            <!-- Dashboard Cards -->
            <div class="dashboard-cards">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">My Courses</h3>
                        <div class="card-icon courses">
                            <i class="fas fa-book-open"></i>
                        </div>
                    </div>
                    <div class="card-value"><?php echo count($courses); ?></div>
                    <p class="card-text">Active courses</p>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Total Students</h3>
                        <div class="card-icon students">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div class="card-value">69</div>
                    <p class="card-text">Across all courses</p>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Upcoming Sessions</h3>
                        <div class="card-icon sessions">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                    <div class="card-value"><?php echo count($upcomingSessions); ?></div>
                    <p class="card-text">This week</p>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">My Rating</h3>
                        <div class="card-icon rating">
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <div class="card-value">4.8</div>
                    <p class="card-text">Based on 47 reviews</p>
                </div>
            </div>

            <!-- Courses Section -->
            <div class="section">
                <div class="section-header">
                    <h2 class="section-title">My Courses</h2>
                    <a href="#" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Course Name</th>
                                <th>Students</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $course): ?>
                            <tr>
                                <td><?php echo $course['name']; ?></td>
                                <td><?php echo $course['students']; ?></td>
                                <td><span class="status <?php echo $course['status']; ?>"><?php echo ucfirst($course['status']); ?></span></td>
                                <td><a href="#" class="btn btn-outline">Manage</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="two-columns" style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <!-- Upcoming Sessions -->
                <div class="section">
                    <div class="section-header">
                        <h2 class="section-title">Upcoming Sessions</h2>
                        <a href="#" class="view-all">View Calendar</a>
                    </div>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Course</th>
                                    <th>Date & Time</th>
                                    <th>Students</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($upcomingSessions as $session): ?>
                                <tr>
                                    <td><?php echo $session['course']; ?></td>
                                    <td><?php echo date('M j', strtotime($session['date'])); ?> at <?php echo $session['time']; ?></td>
                                    <td><?php echo $session['students']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div style="margin-top: 20px; text-align: center;">
                        <a href="#" class="btn btn-primary"><i class="fas fa-plus"></i> Schedule New Session</a>
                    </div>
                </div>

                <!-- Announcements -->
                <div class="section">
                    <div class="section-header">
                        <h2 class="section-title">Announcements</h2>
                        <a href="#" class="view-all">View All</a>
                    </div>
                    <div>
                        <?php foreach ($announcements as $announcement): ?>
                        <div class="announcement-item">
                            <div class="announcement-title"><?php echo $announcement['title']; ?></div>
                            <p><?php echo $announcement['content']; ?></p>
                            <div class="announcement-date"><?php echo date('F j, Y', strtotime($announcement['date'])); ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="footer">
                <p>UniConnect Tutor Dashboard &copy; <?php echo date('Y'); ?>. All rights reserved.</p>
                <p>Need help? Contact support@uniconnect.edu</p>
            </footer>
        </main>
    </div>

    <script>
        // Simple JavaScript for interactive elements
        document.addEventListener('DOMContentLoaded', function() {
            // Highlight active nav link
            const currentPage = window.location.pathname.split('/').pop();
            const navLinks = document.querySelectorAll('.nav-links a');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPage) {
                    link.classList.add('active');
                }
                
                link.addEventListener('click', function(e) {
                    if (this.getAttribute('href') === '#') {
                        e.preventDefault();
                    }
                    
                    navLinks.forEach(item => item.classList.remove('active'));
                    this.classList.add('active');
                });
            });
            
            // Card hover effects
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // Logout confirmation
            const logoutBtn = document.querySelector('.logout-btn');
            logoutBtn.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to logout?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>