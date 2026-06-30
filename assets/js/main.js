// Main JavaScript for E-Learning Portal

// Load courses on page load
document.addEventListener('DOMContentLoaded', function() {
    loadCourses();
    loadCategories();
});

// Load all courses
async function loadCourses() {
    try {
        const response = await fetch('api/courses.php?action=get_all');
        const data = await response.json();
        
        if (data.success) {
            displayCourses(data.data);
        } else {
            showToast('error', 'Failed to load courses');
        }
    } catch (error) {
        console.error('Error loading courses:', error);
        showToast('error', 'Error loading courses');
    }
}

// Load categories for filter
async function loadCategories() {
    try {
        const response = await fetch('api/courses.php?action=get_categories');
        const data = await response.json();
        
        if (data.success) {
            const categoryFilter = document.getElementById('categoryFilter');
            data.data.forEach(category => {
                const option = document.createElement('option');
                option.value = category.category_id;
                option.textContent = category.category_name;
                categoryFilter.appendChild(option);
            });
        }
    } catch (error) {
        console.error('Error loading categories:', error);
    }
}

// Display courses in grid
function displayCourses(courses) {
    const courseGrid = document.getElementById('courseGrid');
    courseGrid.innerHTML = '';
    
    if (courses.length === 0) {
        courseGrid.innerHTML = '<p style="text-align: center; grid-column: 1/-1;">No courses found</p>';
        return;
    }
    
    courses.forEach(course => {
        const courseCard = document.createElement('div');
        courseCard.className = 'course-card';
        
        const thumbnail = course.thumbnail_url || 'https://via.placeholder.com/300x180?text=Course';
        
        courseCard.innerHTML = `
            <img src="${thumbnail}" alt="${course.title}" class="course-thumbnail">
            <div class="course-content">
                <div class="course-category">${course.category_name || 'General'}</div>
                <h3 class="course-title">${course.title}</h3>
                <p class="course-description">${course.description}</p>
                <div class="course-meta">
                    <span>⏱ ${course.duration_hours} hours</span>
                    <span>📊 ${course.difficulty_level}</span>
                </div>
                <div class="course-footer">
                    <div class="course-price">$${course.price}</div>
                    <button class="btn btn-primary" onclick="viewCourse(${course.course_id})">View Details</button>
                </div>
            </div>
        `;
        
        courseGrid.appendChild(courseCard);
    });
}

// Filter courses
async function filterCourses() {
    const category = document.getElementById('categoryFilter').value;
    const difficulty = document.getElementById('difficultyFilter').value;
    const sort = document.getElementById('sortFilter').value;
    
    let sortField = 'created_at';
    let sortOrder = 'DESC';
    
    if (sort === 'price_asc') {
        sortField = 'price';
        sortOrder = 'ASC';
    } else if (sort === 'price_desc') {
        sortField = 'price';
        sortOrder = 'DESC';
    }
    
    try {
        const response = await fetch(`api/courses.php?action=get_all&category=${category}&difficulty=${difficulty}&sort=${sortField}&order=${sortOrder}`);
        const data = await response.json();
        
        if (data.success) {
            displayCourses(data.data);
        } else {
            showToast('error', 'Failed to filter courses');
        }
    } catch (error) {
        console.error('Error filtering courses:', error);
        showToast('error', 'Error filtering courses');
    }
}

// Search courses
async function searchCourses() {
    const query = document.getElementById('searchInput').value;
    
    if (query.trim() === '') {
        loadCourses();
        return;
    }
    
    try {
        const response = await fetch(`api/courses.php?action=search&q=${encodeURIComponent(query)}`);
        const data = await response.json();
        
        if (data.success) {
            displayCourses(data.data);
        } else {
            showToast('error', 'Search failed');
        }
    } catch (error) {
        console.error('Error searching courses:', error);
        showToast('error', 'Error searching courses');
    }
}

// View course details
function viewCourse(courseId) {
    // For now, redirect to a course detail page or show modal
    // This can be expanded to show full course details
    window.location.href = `course-detail.php?id=${courseId}`;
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

// Search on Enter key
document.getElementById('searchInput')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        searchCourses();
    }
});
