<?php
// index.php
require_once 'config/database.php';
require_once 'config/session.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Check if user is logged in
$isLoggedIn = isLoggedIn();
$userData = getCurrentUser();

// If not logged in, redirect to login
if (!$isLoggedIn) {
    header("Location: login.php");
    exit();
}

// Get user stats from database
$userStats = [
    'communication_score' => 65,
    'technical_score' => 72,
    'resume_score' => 78,
    'aptitude_score' => 85,
    'total_practice' => 42,
    'completed_tests' => 15
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACE&HIRE - Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --accent-color: #3b82f6;
            --light-color: #f8fafc;
            --dark-color: #1e293b;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
        }

        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
            color: var(--dark-color);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header Styles */
        header {
            background: white;
            border-radius: 16px;
            padding: 20px 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo h1 {
            color: var(--primary-color);
            font-size: 2.2rem;
            font-weight: 700;
        }

        .logo span {
            color: var(--secondary-color);
        }

        .logo-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: inline-block;
            overflow: hidden;
        }

        .logo-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .logout-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }

        /* Welcome Section */
        .welcome-section {
            background: white;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .welcome-section h2 {
            color: var(--dark-color);
            margin-bottom: 10px;
            font-size: 1.8rem;
        }

        .welcome-section p {
            color: #64748b;
            line-height: 1.6;
            max-width: 800px;
        }

        .progress-container {
            margin-top: 25px;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .progress-bar {
            height: 10px;
            background: #e2e8f0;
            border-radius: 5px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            border-radius: 5px;
            width: <?php echo $userStats['communication_score']; ?>%;
        }

        /* Modules Grid */
        .modules-title {
            font-size: 1.8rem;
            color: var(--dark-color);
            margin-bottom: 20px;
            text-align: center;
        }

        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .module-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .module-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        .module-icon {
            width: 70px;
            height: 70px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 1.8rem;
            color: white;
        }

        .module-card:nth-child(1) .module-icon { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
        .module-card:nth-child(2) .module-icon { background: linear-gradient(135deg, #10b981, #059669); }
        .module-card:nth-child(3) .module-icon { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .module-card:nth-child(4) .module-icon { background: linear-gradient(135deg, #3b82f6, #2563eb); }

        .module-card h3 {
            font-size: 1.4rem;
            margin-bottom: 15px;
            color: var(--dark-color);
        }

        .module-card p {
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 20px;
        }

        .module-stats {
            display: flex;
            justify-content: space-between;
            color: #94a3b8;
            font-size: 0.9rem;
        }

        .module-link {
            display: inline-block;
            margin-top: 15px;
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .module-link i {
            transition: transform 0.2s;
        }

        .module-card:hover .module-link i {
            transform: translateX(5px);
        }

        /* Stats Section */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .stat-label {
            color: #64748b;
            font-weight: 600;
        }

        /* Team Section */
        .team-section {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .team-section h2 {
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: var(--dark-color);
            text-align: center;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .team-member {
            text-align: center;
            padding: 20px;
            background: #f8fafc;
            border-radius: 12px;
            transition: transform 0.3s;
        }

        .team-member:hover {
            transform: translateY(-5px);
        }

        .member-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: var(--primary-color);
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.5rem;
        }

        .team-member h4 {
            margin-bottom: 5px;
            color: var(--dark-color);
        }

        .team-member p {
            color: #64748b;
            font-size: 0.9rem;
        }

        /* Footer */
        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            color: #64748b;
            font-size: 0.9rem;
        }

        .batch-info {
            background: white;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 15px;
            display: inline-block;
            font-weight: 600;
            color: var(--primary-color);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .modules-grid {
                grid-template-columns: 1fr;
            }
            
            .module-card {
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header>
            <div class="logo">
                <img src="assets/logo.svg" alt="A&H logo" class="logo-icon">
                <h1>ACE<span>&</span>HIRE</h1>
            </div>
            <div class="user-info">
                <div class="user-avatar"><?php echo substr($userData['name'], 0, 1); ?></div>
                <div>
                    <p style="font-weight: 600;">Welcome, <?php echo htmlspecialchars($userData['name']); ?></p>
                    <p style="font-size: 0.9rem; color: #64748b;">Registration: <?php echo htmlspecialchars($userData['reg_number']); ?></p>
                </div>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </header>

        <!-- Welcome Section -->
        <section class="welcome-section">
            <h2>Welcome to Your Placement Preparation Hub</h2>
            <p>A complete web-based platform to help students prepare for campus placements and job interviews. Improve essential employability skills through structured learning and practice modules.</p>
            
            <div class="progress-container">
                <div class="progress-label">
                    <span>Overall Preparation Progress</span>
                    <span><?php echo $userStats['communication_score']; ?>%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" id="progressFill"></div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $userStats['total_practice']; ?></div>
                <div class="stat-label">Practice Sessions</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $userStats['completed_tests']; ?></div>
                <div class="stat-label">Tests Completed</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $userStats['resume_score']; ?>%</div>
                <div class="stat-label">Resume Score</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $userStats['aptitude_score']; ?>%</div>
                <div class="stat-label">Aptitude Score</div>
            </div>
        </div>

        <!-- Modules Section -->
        <h2 class="modules-title">Preparation Modules</h2>
        <div class="modules-grid">
            <!-- Module 1 -->
            <div class="module-card" onclick="window.location.href='communication.html'">
                <div class="module-icon">
                    <i class="fas fa-comments"></i>
                </div>
                <h3>Communication Skills</h3>
                <p>Practice interview communication, improve verbal and non-verbal skills, and master interview dialogues with AI-powered feedback.</p>
                <div class="module-stats">
                    <span><i class="far fa-clock"></i> 15+ Exercises</span>
                    <span><i class="far fa-check-circle"></i> <?php echo $userStats['communication_score']; ?>% Completed</span>
                </div>
                <a href="communication.html" class="module-link">Start Practice <i class="fas fa-arrow-right"></i></a>
            </div>

            <!-- Module 2 -->
            <div class="module-card" onclick="window.location.href='technical.html'">
                <div class="module-icon">
                    <i class="fas fa-code"></i>
                </div>
                <h3>Technical & Coding</h3>
                <p>Strengthen technical fundamentals and programming skills with questions from various languages and technologies.</p>
                <div class="module-stats">
                    <span><i class="far fa-clock"></i> 200+ Questions</span>
                    <span><i class="far fa-check-circle"></i> <?php echo $userStats['technical_score']; ?>% Completed</span>
                </div>
                <a href="technical.html" class="module-link">Explore Questions <i class="fas fa-arrow-right"></i></a>
            </div>

            <!-- Module 3 -->
            <div class="module-card" onclick="window.location.href='resume.html'">
                <div class="module-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h3>Resume Improvisation</h3>
                <p>Optimize your resume using AI tools with ATS score checker to ensure better shortlisting by recruiters.</p>
                <div class="module-stats">
                    <span><i class="far fa-clock"></i> AI-Powered Tools</span>
                    <span><i class="far fa-check-circle"></i> Resume Score: <?php echo $userStats['resume_score']; ?></span>
                </div>
                <a href="resume.html" class="module-link">Check Resume <i class="fas fa-arrow-right"></i></a>
            </div>

            <!-- Module 4 -->
            <div class="module-card" onclick="window.location.href='aptitude.html'">
                <div class="module-icon">
                    <i class="fas fa-brain"></i>
                </div>
                <h3>Aptitude Mock Tests</h3>
                <p>Regularly attempt aptitude tests to assess your progress and improve quantitative, logical, and verbal reasoning.</p>
                <div class="module-stats">
                    <span><i class="far fa-clock"></i> 10+ Mock Tests</span>
                    <span><i class="far fa-check-circle"></i> <?php echo $userStats['aptitude_score']; ?>% Completed</span>
                </div>
                <a href="aptitude.html" class="module-link">Take Tests <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <!-- Footer -->
        <footer>
            <p>ACE&HIRE - Complete Placement Preparation Platform</p>
            <p>© <?php echo date('Y'); ?> All Rights Reserved</p>
        </footer>
    </div>

    <script>
        // Progress bar animation
        window.addEventListener('load', () => {
            const progressFill = document.getElementById('progressFill');
            const targetWidth = progressFill.style.width;
            progressFill.style.width = '0%';
            
            setTimeout(() => {
                progressFill.style.transition = 'width 1.5s ease';
                progressFill.style.width = targetWidth;
            }, 300);
        });

        // Add click animations to module cards
        document.querySelectorAll('.module-card').forEach(card => {
            card.addEventListener('click', function() {
                this.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });
    </script>
</body>
</html>