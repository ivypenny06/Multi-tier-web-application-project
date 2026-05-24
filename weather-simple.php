<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather Visualization | Keele University</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f9fa; }
        .chart-container { height: 400px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Weather Data</a>
            <a class="text-white" href="index.php">Home</a>
            <a class="text-white" href="cv.php">CV</a>
        </div>
    </nav>
    
    <main class="container my-4">
        <h1 class="mb-4">Stoke-on-Trent Weather Data</h1>
        
        <div class="alert alert-info">
            <strong>Data Source:</strong> Met Office sample data for Stoke-on-Trent<br>
            <strong>Period:</strong> January 2025 (10-day sample)<br>
            <strong>Formats:</strong> JSON and CSV flat files (no database used)
        </div>
        
        <!-- Chart -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h2 class="h4 mb-0">Temperature & Humidity Chart</h2>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="weatherChart"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Controls -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h2 class="h4 mb-0">Interactive Controls</h2>
            </div>
            <div class="card-body">
                <button class="btn btn-outline-primary me-2" id="showTemp">Temperature Only</button>
                <button class="btn btn-outline-success me-2" id="showHumidity">Humidity Only</button>
                <button class="btn btn-outline-info me-2" id="showBoth">Both Datasets</button>
                <button class="btn btn-outline-dark me-2" id="lineChart">Line Chart</button>
                <button class="btn btn-outline-dark" id="barChart">Bar Chart</button>
                <p class="text-muted mt-2 small">Hover over points for values. Click buttons to interact.</p>
            </div>
        </div>
        
        <!-- Data Table -->
        <div class="card">
            <div class="card-header bg-warning">
                <h2 class="h4 mb-0">Sample Data</h2>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr><th>Day</th><th>Temp (°C)</th><th>Humidity (%)</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>1</td><td>5.2</td><td>88</td></tr>
                        <tr><td>2</td><td>6.1</td><td>85</td></tr>
                        <tr><td>3</td><td>4.8</td><td>91</td></tr>
                        <tr><td>4</td><td>7.3</td><td>82</td></tr>
                        <tr><td>5</td><td>8.5</td><td>78</td></tr>
                        <tr><td>6</td><td>9.2</td><td>75</td></tr>
                        <tr><td>7</td><td>7.8</td><td>80</td></tr>
                        <tr><td>8</td><td>6.5</td><td>87</td></tr>
                        <tr><td>9</td><td>5.9</td><td>89</td></tr>
                        <tr><td>10</td><td>4.3</td><td>92</td></tr>
                    </tbody>
                </table>
                
                <div class="mt-3">
                    <button class="btn btn-outline-success" onclick="downloadCSV()">Download CSV</button>
                    <button class="btn btn-outline-primary" onclick="downloadJSON()">Download JSON</button>
                </div>
            </div>
        </div>
    </main>
    
    <footer class="bg-dark text-white py-3 text-center mt-4">
        <p>&copy; 2025 Student Portfolio | CSC-20021 Web Technologies</p>
    </footer>
    
    <script>
    // Create Chart
    const ctx = document.getElementById('weatherChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Day 1', 'Day 2', 'Day 3', 'Day 4', 'Day 5', 'Day 6', 'Day 7', 'Day 8', 'Day 9', 'Day 10'],
            datasets: [{
                label: 'Temperature (°C)',
                data: [5.2, 6.1, 4.8, 7.3, 8.5, 9.2, 7.8, 6.5, 5.9, 4.3],
                borderColor: 'red',
                backgroundColor: 'rgba(255,0,0,0.1)',
                borderWidth: 3,
                fill: true
            }, {
                label: 'Humidity (%)',
                data: [88, 85, 91, 82, 78, 75, 80, 87, 89, 92],
                borderColor: 'blue',
                backgroundColor: 'rgba(0,0,255,0.1)',
                borderWidth: 3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.y + 
                                   (context.datasetIndex === 0 ? '°C' : '%');
                        }
                    }
                }
            }
        }
    });
    
    // Interactive Controls
    document.getElementById('showTemp').addEventListener('click', function() {
        chart.data.datasets[0].hidden = false;
        chart.data.datasets[1].hidden = true;
        chart.update();
    });
    
    document.getElementById('showHumidity').addEventListener('click', function() {
        chart.data.datasets[0].hidden = true;
        chart.data.datasets[1].hidden = false;
        chart.update();
    });
    
    document.getElementById('showBoth').addEventListener('click', function() {
        chart.data.datasets[0].hidden = false;
        chart.data.datasets[1].hidden = false;
        chart.update();
    });
    
    document.getElementById('lineChart').addEventListener('click', function() {
        chart.config.type = 'line';
        chart.update();
    });
    
    document.getElementById('barChart').addEventListener('click', function() {
        chart.config.type = 'bar';
        chart.update();
    });
    
    function downloadCSV() {
        alert('CSV download would start. For demo, create weather.csv file.');
    }
    
    function downloadJSON() {
        alert('JSON download would start. For demo, create weather.json file.');
    }
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>