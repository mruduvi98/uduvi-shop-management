// Dashboard JavaScript
document.addEventListener('DOMContentLoaded', function() {
    updateCurrentDate();
    loadNotifications();
    initCharts();
});

// Update current date
function updateCurrentDate() {
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const today = new Date();
    document.getElementById('currentDate').textContent = today.toLocaleDateString('en-US', options);
}

// Load notifications
function loadNotifications() {
    // This would fetch from backend
    // For now, just initialize the notification badge
    const badge = document.getElementById('notificationBadge');
    if (badge) {
        badge.textContent = '0';
    }
}

// Initialize charts (if using Chart.js)
function initCharts() {
    // Charts initialization would go here
}

console.log('Dashboard loaded successfully');
