<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curriculum Vitae | Keele University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8f9fa; }
        .skill-bar { height: 25px; margin-bottom: 15px; border-radius: 5px; }
        .card { border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 20px; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-code"></i> Web Portfolio
            </a>
            <div>
                <a class="text-white me-3" href="index.php">Home</a>
                <a class="text-white me-3" href="cv-simple.php">CV</a>
                <a class="text-white me-3" href="weather-simple.php">Weather</a>
                <a class="text-white" href="login.php">Login</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container my-5">
        <h1 class="mb-4">Curriculum Vitae</h1>
        
        <!-- Profile Summary -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h2 class="h4 mb-0"><i class="fas fa-user"></i> Profile Summary</h2>
            </div>
            <div class="card-body">
                <p>A dedicated web development student with hands-on experience in responsive design, data visualization, and secure authentication systems. Currently studying Web Technologies at Keele University, focusing on modern web development principles.</p>
            </div>
        </div>
        
        <!-- Technical Skills -->
        <div class="card">
            <div class="card-header bg-success text-white">
                <h2 class="h4 mb-0"><i class="fas fa-cogs"></i> Technical Skills</h2>
            </div>
            <div class="card-body">
                <h5>Frontend Development</h5>
                <div class="skill-bar">
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: 90%">HTML5/CSS3 (90%)</div>
                    </div>
                </div>
                <div class="skill-bar">
                    <div class="progress">
                        <div class="progress-bar bg-info" style="width: 85%">JavaScript (85%)</div>
                    </div>
                </div>
                <div class="skill-bar">
                    <div class="progress">
                        <div class="progress-bar bg-primary" style="width: 88%">Bootstrap 5 (88%)</div>
                    </div>
                </div>
                
                <h5 class="mt-4">Backend Development</h5>
                <div class="skill-bar">
                    <div class="progress">
                        <div class="progress-bar bg-danger" style="width: 78%">PHP (78%)</div>
                    </div>
                </div>
                <div class="skill-bar">
                    <div class="progress">
                        <div class="progress-bar bg-warning" style="width: 82%">File Handling (CSV/JSON) (82%)</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-8">
                <!-- Academic Highlights -->
                <div class="card h-100">
                    <div class="card-header bg-info text-white">
                        <h2 class="h4 mb-0"><i class="fas fa-award"></i> Academic Highlights</h2>
                    </div>
                    <div class="card-body">
                        <ul>
                            <li>Developed responsive portfolio meeting WCAG 2.1 accessibility standards</li>
                            <li>Created interactive data visualization with Chart.js</li>
                            <li>Implemented secure PHP login system with session management</li>
                            <li>Designed mobile-first responsive websites using Bootstrap 5</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <!-- Keele Modules -->
                <div class="card h-100">
                    <div class="card-header bg-warning">
                        <h2 class="h4 mb-0"><i class="fas fa-book"></i> Keele University Modules</h2>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li><a href="https://www.keele.ac.uk/study/modules/catalogue/" target="_blank">Web Technologies</a></li>
                            <li><a href="https://www.keele.ac.uk/study/modules/catalogue/" target="_blank">Database Systems</a></li>
                            <li><a href="https://www.keele.ac.uk/study/modules/catalogue/" target="_blank">Software Engineering</a></li>
                            <li><a href="https://www.keele.ac.uk/study/modules/catalogue/" target="_blank">Human-Computer Interaction</a></li>
                        </ul>
                        <p class="small text-muted mt-2">Links open Keele University's official website in a new tab.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Achievements -->
        <div class="card mt-4">
            <div class="card-header bg-secondary text-white">
                <h2 class="h4 mb-0"><i class="fas fa-trophy"></i> Achievements</h2>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-3">
                        <div class="border rounded p-3">
                            <i class="fas fa-medal fa-2x text-warning mb-2"></i>
                            <h5>Best Web Project</h5>
                            <p class="small">Awarded for innovative responsive design</p>
                        </div>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="border rounded p-3">
                            <i class="fas fa-universal-access fa-2x text-primary mb-2"></i>
                            <h5>Accessibility Advocate</h5>
                            <p class="small">All projects meet WCAG 2.1 AA standards</p>
                        </div>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="border rounded p-3">
                            <i class="fas fa-code-branch fa-2x text-success mb-2"></i>
                            <h5>GitHub Contributor</h5>
                            <p class="small">Open-source web components library</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="text-center">
                <p class="mb-0">&copy; 2025 Student Portfolio | CSC-20021 Web Technologies | Keele University</p>
                <p class="small text-muted">This is a coursework submission. No personal identifiers are included.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>