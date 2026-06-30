// Student Dashboard JavaScript

// Load enrolled courses on page load
document.addEventListener('DOMContentLoaded', function() {
    loadEnrolledCourses();
    loadDashboardStats();
});

// Load enrolled courses
async function loadEnrolledCourses() {
    try {
        const response = await fetch('api/enrollments.php?action=get_user_enrollments');
        const data = await response.json();
        
        if (data.success) {
            displayEnrolledCourses(data.data);
            updateStats(data.data);
        } else {
            showToast('error', 'Failed to load enrolled courses');
        }
    } catch (error) {
        console.error('Error loading enrolled courses:', error);
        showToast('error', 'Error loading courses');
    }
}

// Display enrolled courses
function displayEnrolledCourses(enrollments) {
    const container = document.getElementById('enrolledCoursesList');
    container.innerHTML = '';
    
    if (enrollments.length === 0) {
        container.innerHTML = `
            <div style="text-align: center; padding: 2rem;">
                <p>You haven't enrolled in any courses yet.</p>
                <a href="index.php" class="btn btn-primary" style="margin-top: 1rem;">Browse Courses</a>
            </div>
        `;
        return;
    }
    
    enrollments.forEach(enrollment => {
        const courseItem = document.createElement('div');
        courseItem.className = 'enrolled-course-item';
        
        const thumbnail = enrollment.thumbnail_url || 'https://via.placeholder.com/100x60?text=Course';
        
        courseItem.innerHTML = `
            <div style="display: flex; align-items: center; gap: 1rem; flex: 1;">
                <img src="${thumbnail}" alt="${enrollment.title}" style="width: 100px; height: 60px; object-fit: cover; border-radius: 4px;">
                <div>
                    <h4 style="margin-bottom: 0.25rem;">${enrollment.title}</h4>
                    <p style="color: var(--text-light); font-size: 0.875rem;">${enrollment.category_name || 'General'}</p>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 2rem;">
                <div>
                    <span style="font-size: 0.875rem; color: var(--text-light);">Progress:</span>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: ${enrollment.progress_percentage}%"></div>
                    </div>
                    <span style="font-size: 0.875rem; margin-left: 0.5rem;">${enrollment.progress_percentage}%</span>
                </div>
                <button class="btn btn-primary" onclick="continueCourse(${enrollment.course_id})">Continue</button>
            </div>
        `;
        
        container.appendChild(courseItem);
    });
}

// Update dashboard stats
function updateStats(enrollments) {
    const enrolledCount = enrollments.length;
    const inProgressCount = enrollments.filter(e => e.status === 'active').length;
    const completedCount = enrollments.filter(e => e.status === 'completed').length;
    
    // Calculate hours learned (assuming 1 hour per completed lesson)
    let totalHours = 0;
    enrollments.forEach(e => {
        if (e.completed_lessons) {
            totalHours += e.completed_lessons;
        }
    });
    
    document.getElementById('enrolledCount').textContent = enrolledCount;
    document.getElementById('inProgressCount').textContent = inProgressCount;
    document.getElementById('completedCount').textContent = completedCount;
    document.getElementById('hoursLearned').textContent = totalHours;
}

// Load dashboard stats from API
async function loadDashboardStats() {
    // This could be expanded to fetch more detailed stats
    // For now, we calculate from enrollments
}

// Continue learning a course
function continueCourse(courseId) {
    window.location.href = `course-view.php?id=${courseId}`;
}

// Show profile (placeholder)
function showProfile() {
    showToast('info', 'Profile feature coming soon');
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
