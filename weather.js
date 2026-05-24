// Weather Chart Implementation for Stoke-on-Trent Data
document.addEventListener('DOMContentLoaded', function() {
    
    // Load weather data from JSON file
    fetch('http://localhost/CSC-20021-coursework-24036478/data/weather.json')
        .then(response => response.json())
        .then(data => {
            createChart(data.data);
            setupControls();
        })
        .catch(error => {
            console.error('Error loading weather data:', error);
            document.querySelector('.card-body').innerHTML += 
                '<div class="alert alert-danger">Error loading weather data. Please check the data files.</div>';
        });
    
    function createChart(weatherData) {
        const ctx = document.getElementById('weatherChart').getContext('2d');
        
        // Extract data
        const days = weatherData.map(item => `Day ${item.day}`);
        const temperatures = weatherData.map(item => item.temp);
        const humidities = weatherData.map(item => item.humidity);
        
        // Create the chart
        window.weatherChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: days,
                datasets: [
                    {
                        label: 'Temperature (°C)',
                        data: temperatures,
                        borderColor: 'rgb(255, 99, 132)',
                        backgroundColor: 'rgba(255, 99, 132, 0.2)',
                        borderWidth: 3,
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Humidity (%)',
                        data: humidities,
                        borderColor: 'rgb(54, 162, 235)',
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                        borderWidth: 3,
                        tension: 0.3,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.datasetIndex === 0) {
                                    label += context.parsed.y + '°C';
                                } else {
                                    label += context.parsed.y + '%';
                                }
                                return label;
                            }
                        }
                    },
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Day of Month',
                            color: '#666',
                            font: {
                                size: 14,
                                weight: 'bold'
                            }
                        }
                    },
                    y: {
                        beginAtZero: false,
                        title: {
                            display: true,
                            text: 'Temperature (°C) / Humidity (%)',
                            color: '#666',
                            font: {
                                size: 14,
                                weight: 'bold'
                            }
                        }
                    }
                }
            }
        });
    }
    
    function setupControls() {
        // Dataset visibility controls
        document.getElementById('showTemp').addEventListener('click', function() {
            window.weatherChart.data.datasets[0].hidden = false;
            window.weatherChart.data.datasets[1].hidden = true;
            window.weatherChart.update();
            updateActiveButton(this);
        });
        
        document.getElementById('showHumidity').addEventListener('click', function() {
            window.weatherChart.data.datasets[0].hidden = true;
            window.weatherChart.data.datasets[1].hidden = false;
            window.weatherChart.update();
            updateActiveButton(this);
        });
        
        document.getElementById('showBoth').addEventListener('click', function() {
            window.weatherChart.data.datasets[0].hidden = false;
            window.weatherChart.data.datasets[1].hidden = false;
            window.weatherChart.update();
            updateActiveButton(this);
        });
        
        // Chart type controls
        document.getElementById('lineChart').addEventListener('click', function() {
            window.weatherChart.config.type = 'line';
            window.weatherChart.update();
            updateActiveButton(this);
        });
        
        document.getElementById('barChart').addEventListener('click', function() {
            window.weatherChart.config.type = 'bar';
            window.weatherChart.update();
            updateActiveButton(this);
        });
        
        function updateActiveButton(clickedButton) {
            // Remove active class from all buttons in the same group
            const parent = clickedButton.parentElement;
            const buttons = parent.querySelectorAll('button');
            buttons.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            clickedButton.classList.add('active');
        }
    }
});