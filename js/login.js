/* login.js */
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    const loginMessage = document.getElementById('loginMessage');
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const submitButton = loginForm.querySelector('button[type="submit"]');

    // Toggle password visibility
    togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });

    // Handle floating labels
    document.querySelectorAll('.input-group input').forEach(input => {
        input.addEventListener('focus', () => {
            input.parentElement.classList.add('focused');
        });

        input.addEventListener('blur', () => {
            if (!input.value) {
                input.parentElement.classList.remove('focused');
            }
        });

        // Check initial state (for autofill)
        if (input.value) {
            input.parentElement.classList.add('focused');
        }
    });

    // Handle form submission
    loginForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Show loading state
        submitButton.classList.add('loading');
        
        const formData = new FormData(this);

        try {
            const response = await fetch('sign-in.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                showMessage('Login successful! Redirecting...', 'success');
                setTimeout(() => {
                    window.location.href = 'admin.php';
                }, 1500);
            } else {
                showMessage(data.message || 'Login failed. Please try again.', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showMessage('An error occurred. Please try again.', 'error');
        } finally {
            submitButton.classList.remove('loading');
        }
    });

    // Show message function
    function showMessage(message, type) {
        loginMessage.textContent = message;
        loginMessage.className = 'alert show ' + type;
        
        // Hide message after 5 seconds
        setTimeout(() => {
            loginMessage.classList.remove('show');
        }, 5000);
    }

    // Add input animations
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('focus', () => {
            input.parentElement.querySelector('i:not(.toggle-password)').style.color = '#007bff';
        });

        input.addEventListener('blur', () => {
            if (!input.value) {
                input.parentElement.querySelector('i:not(.toggle-password)').style.color = 'rgba(255, 255, 255, 0.5)';
            }
        });
    });
});