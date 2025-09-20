// promotion-popup.js
console.log('Promotion popup script executing');

window.showLeadForm = function() {
    console.log('Showing lead form');
    document.getElementById('promoView').style.display = 'none';
    document.getElementById('leadFormView').style.display = 'block';
};

window.submitLeadForm = function(event) {
    event.preventDefault();
    console.log('Submitting lead form');
    
    const form = event.target;
    const submitBtn = form.querySelector('.submit-btn');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Processing...';
    
    const formData = new FormData(form);
    
    fetch('handle_promotion.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Set session via AJAX
            fetch('set_promotion_session.php');
            document.getElementById('leadFormView').style.display = 'none';
            document.getElementById('successView').style.display = 'block';
        } else {
            throw new Error(data.message || 'Submission failed');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('There was an error processing your request. Please try again.');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = 'GET MY EXCLUSIVE DISCOUNT';
    });
};

function initializeCountdown() {
    console.log('Initializing countdown');
    const endDate = new Date('2024-11-27T23:59:59');
    
    function updateCountdown() {
        const now = new Date().getTime();
        const distance = endDate - now;
        const countdownEl = document.getElementById('countdown');
        
        if (!countdownEl) return;
        
        if (distance < 0) {
            countdownEl.innerHTML = "OFFER EXPIRED";
            return;
        }
        
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        countdownEl.innerHTML = `${days}d ${hours}h ${minutes}m ${seconds}s`;
    }
    
    updateCountdown();
    setInterval(updateCountdown, 1000);
}

function closePopup() {
    console.log('Closing popup');
    document.getElementById('blackFridayPopup').style.display = 'none';
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    const popup = document.getElementById('blackFridayPopup');
    if (!popup) return;

    // Initialize countdown
    initializeCountdown();

    // Add event listeners
    const closeBtn = popup.querySelector('.close-popup');
    if (closeBtn) {
        closeBtn.addEventListener('click', closePopup);
    }

    popup.addEventListener('click', function(e) {
        if (e.target === this) {
            closePopup();
        }
    });
});