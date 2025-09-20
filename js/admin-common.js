// js/admin-common.js
document.addEventListener('DOMContentLoaded', function() {
    const logoutBtn = document.getElementById('logoutBtn');
    
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Simple redirect to logout.php which handles the session destruction
            window.location.href = 'logout.php';
        });
    }
});