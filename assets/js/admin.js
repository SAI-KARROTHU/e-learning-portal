// Admin Dashboard JavaScript with Chart.js

let enrollmentChart, categoryChart, revenueChart;

// Load dashboard data on page load
document.addEventListener('DOMContentLoaded', function() {
    loadDashboardStats();
    loadEnrollmentChart();
    loadCategoryDistribution();
    loadRevenueChart();
});

// Load dashboard statistics
async function loadDashboardStats() {
    try {
        const response = await fetch('../api/analytics.php?action=get_dashboard_stats');
        const data = await response.json();
        
        if (data.success) {
            const stats = data.data;
            
            document.getElementById('totalUsers').textContent = stats.totalUsers;
            document.getElementById('totalCourses').textContent = stats.totalCourses;
            document.getElementById('totalEnrollments').textContent = stats.totalEnrollments;
            document.getElementById('totalRevenue').textContent = '$' + (stats.totalRevenue || 0).toFixed(2);
            document.getElementById('newUsers').textContent = stats.newUsersThisMonth;
            document.getElementById('newEnrollments').textContent = stats.newEnrollmentsThisMonth;
            document.getElementById('activeEnrollments').textContent = stats.activeEnrollments;
            document.getElementById('completedEnrollments').textContent = stats.completedEnrollments;
        } else {
            showToast('error', 'Failed to load dashboard stats');
        }
    } catch (error) {
        console.error('Error loading dashboard stats:', error);
        showToast('error', 'Error loading stats');
    }
}

// Load enrollment chart
async function loadEnrollmentChart() {
    try {
        const response = await fetch('../api/analytics.php?action=get_enrollment_chart');
        const data = await response.json();
        
        if (data.success) {
            const chartData = data.data;
            
            const labels = chartData.map(d => d.month);
            const values = chartData.map(d => d.count);
            
            const ctx = document.getElementById('enrollmentChart').getContext('2d');
            
            if (enrollmentChart) {
                enrollmentChart.destroy();
            }
            
            enrollmentChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Enrollments',
                        data: values,
                        borderColor: '#4f46e5',
                        backgroundColor: 'rgba(79, 70, 229, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    } catch (error) {
        console.error('Error loading enrollment chart:', error);
    }
}

// Load category distribution chart
async function loadCategoryDistribution() {
    try {
        const response = await fetch('../api/analytics.php?action=get_category_distribution');
        const data = await response.json();
        
        if (data.success) {
            const chartData = data.data;
            
            const labels = chartData.map(d => d.category);
            const values = chartData.map(d => d.count);
            
            const ctx = document.getElementById('categoryChart').getContext('2d');
            
            if (categoryChart) {
                categoryChart.destroy();
            }
            
            categoryChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: values,
                        backgroundColor: [
                            '#4f46e5',
                            '#10b981',
                            '#f59e0b',
                            '#ef4444',
                            '#8b5cf6'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }
    } catch (error) {
        console.error('Error loading category chart:', error);
    }
}

// Load revenue chart
async function loadRevenueChart() {
    try {
        const response = await fetch('../api/analytics.php?action=get_revenue_chart');
        const data = await response.json();
        
        if (data.success) {
            const chartData = data.data;
            
            const labels = chartData.map(d => d.month);
            const values = chartData.map(d => d.revenue);
            
            const ctx = document.getElementById('revenueChart').getContext('2d');
            
            if (revenueChart) {
                revenueChart.destroy();
            }
            
            revenueChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Revenue ($)',
                        data: values,
                        backgroundColor: '#10b981'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    } catch (error) {
        console.error('Error loading revenue chart:', error);
    }
}

// Show toast notification
function showToast(type, message) {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 3000);
}
