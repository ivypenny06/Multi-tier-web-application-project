<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Protected Area</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .admin-header { background: #28a745; color: white; padding: 30px; border-radius: 10px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Web Portfolio</a>
            <div>
                <a class="text-white me-3" href="index.php">Home</a>
                <a class="text-white me-3" href="cv-simple.php">CV</a>
                <a class="text-white me-3" href="weather-simple.php">Weather</a>
                <a class="text-white me-3" href="submit.php">Admin</a>
                <a class="text-white" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container my-5">
        <div class="admin-header text-center mb-5">
            <h1>🛡️ Admin Panel</h1>
            <p class="lead">Protected Area - Authenticated Access Required</p>
        </div>
        
        <div class="alert alert-success">
            <h4>✅ Access Granted</h4>
            <p>Welcome, <strong>admin</strong>! You have successfully accessed the protected admin area.</p>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header bg-primary text-white">
                        <h5>📊 Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="weather-simple.php" class="btn btn-outline-primary">View Weather Data</a>
                            <a href="cv-simple.php" class="btn btn-outline-secondary">View CV Page</a>
                            <a href="weather.json" target="_blank" class="btn btn-outline-info">View JSON Data</a>
                            <a href="weather.csv" target="_blank" class="btn btn-outline-success">View CSV Data</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header bg-warning">
                        <h5>🔒 Security Information</h5>
                    </div>
                    <div class="card-body">
                        <p>This demonstrates:</p>
                        <ul>
                            <li>Login requirement for access</li>
                            <li>Credential validation</li>
                            <li>Protected resource access</li>
                            <li>Session state management</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="logout.php" class="btn btn-danger btn-lg">🚪 Logout</a>
        </div>
    </div>
    
    <footer class="bg-dark text-white py-4 text-center mt-5">
        <div class="container">
            <p class="mb-0">© 2025 Student Portfolio | CSC-20021 Web Technologies</p>
        </div>
    </footer>
    
    <script>
    // Simple access check
    if (!localStorage.getItem('isLoggedIn') && !sessionStorage.getItem('isLoggedIn')) {
        alert('Please login first!');
        window.location.href = 'login.php';
    }
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>