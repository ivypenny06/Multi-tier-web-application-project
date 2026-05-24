<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Technologies Portfolio | Keele University</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .hero {
            background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
            color: white;
            border-radius: 10px;
            padding: 60px 20px;
            margin-bottom: 40px;
        }
        .card {
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            margin-bottom: 20px;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        footer {
            margin-top: 3rem;
            box-shadow: 0 -2px 4px rgba(0,0,0,0.1);
        }
        .btn {
            padding: 12px 24px;
            font-weight: 500;
            border-radius: 8px;
        }
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        .nav-link {
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
        }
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
                <a class="text-white me-3 nav-link" href="index.php">
                    <i class="fas fa-home"></i> Home
                </a>
                <a class="text-white me-3 nav-link" href="cv-simple.php">
                    <i class="fas fa-user-graduate"></i> CV
                </a>
                <a class="text-white me-3 nav-link" href="weather-simple.php">
                    <i class="fas fa-cloud-sun"></i> Weather
                </a>
                <a class="text-white nav-link" href="login.html">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container my-5">
        <!-- Hero Section -->
        <div class="hero text-center">
            <h1 class="display-4 fw-bold mb-4">Web Technologies Portfolio</h1>
            <p class="lead mb-4">Demonstrating responsive design, data visualization, and secure authentication</p>
            <div class="mt-4">
                <a href="cv-simple.php" class="btn btn-light btn-lg me-3">
                    <i class="fas fa-file-alt"></i> View CV
                </a>
                <a href="weather-simple.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-chart-line"></i> Weather Data
                </a>
                <a href="login.html" class="btn btn-warning btn-lg ms-3">
                    <i class="fas fa-lock"></i> Admin Login
                </a>
            </div>
        </div>

        <!-- Features Section -->
        <div class="row">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="feature-icon text-primary">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3 class="card-title">Responsive Design</h3>
                        <p class="card-text">Built with Bootstrap 5 for seamless experience across all devices - mobile, tablet, and desktop.</p>
                        <div class="mt-3">
                            <span class="badge bg-primary me-1">HTML5</span>
                            <span class="badge bg-info">CSS3</span>
                            <span class="badge bg-warning">Bootstrap</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="feature-icon text-success">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h3 class="card-title">Data Visualization</h3>
                        <p class="card-text">Interactive weather charts using Chart.js with tooltips, dataset switching, and JSON/CSV data.</p>
                        <div class="mt-3">
                            <span class="badge bg-success me-1">Chart.js</span>
                            <span class="badge bg-secondary">JavaScript</span>
                            <span class="badge bg-dark">JSON/CSV</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="feature-icon text-danger">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h3 class="card-title">Secure Authentication</h3>
                        <p class="card-text">Login system with credential validation, protected admin area, and session management.</p>
                        <div class="mt-3">
                            <span class="badge bg-danger me-1">Login System</span>
                            <span class="badge bg-secondary">Access Control</span>
                            <span class="badge bg-dark">CSV Storage</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Login System Demo -->
        <div class="card mt-5">
            <div class="card-header bg-info text-white">
                <h3 class="h4 mb-0"><i class="fas fa-lock"></i> Login System Demo</h3>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <p>Experience the secure login system implemented for this portfolio:</p>
                        <ul>
                            <li>Login form with client-side validation</li>
                            <li>Credentials stored in <code>credentials.csv</code> file</li>
                            <li>Protected admin panel requiring authentication</li>
                            <li>Session management and logout functionality</li>
                        </ul>
                        <p class="mb-0"><strong>Demo Credentials:</strong> Username: <code>admin</code> | Password: <code>admin</code></p>
                    </div>
                    <div class="col-md-4 text-center">
                        <a href="login.html" class="btn btn-primary btn-lg">
                            <i class="fas fa-sign-in-alt"></i> Try Login System
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Assessment Info -->
        <div class="card mt-5">
            <div class="card-header bg-warning">
                <h3 class="h4 mb-0"><i class="fas fa-info-circle"></i> Assessment Information</h3>
            </div>
            <div class="card-body">
                <p>This portfolio website is developed for <strong>CSC-20021 Web Technologies</strong> module at Keele University.</p>
                <p><strong>Module Learning Outcomes Demonstrated:</strong></p>
                <ul>
                    <li>Design and code multi-tier web applications</li>
                    <li>Understand technical, social and security issues in web development</li>
                    <li>Apply techniques for configuring web servers</li>
                </ul>
                <p class="mb-0"><strong>Submission Deadline:</strong> 11 December 2025, 1:00 PM</p>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Accessibility Statement</h5>
                    <p>This website follows WCAG 2.1 guidelines with semantic HTML, keyboard navigation, alt text for images, and sufficient color contrast.</p>
                </div>
                <div class="col-md-6">
                    <h5>Technologies Used</h5>
                    <p>HTML5, CSS3, Bootstrap 5, JavaScript, Chart.js, Flat-file storage (CSV/JSON)</p>
                </div>
            </div>
            <hr class="bg-light">
            <div class="text-center">
                <p class="mb-0">&copy; 2025 Student Portfolio | CSC-20021 Web Technologies | Keele University</p>
                <p class="small text-muted">This is a coursework submission. No personal identifiers are included.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>