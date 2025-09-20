<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Basic Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Request a Quote | Professional Services by WriteNow Agency</title>
    <meta name="description" content="Get a customized quote for your project. Professional services including web development, marketing, and creative solutions. Serving clients in South Africa and USA.">
    <meta name="author" content="WriteNow Agency">
    <meta name="keywords" content="quote request, business services quote, project estimation, professional services, South Africa, USA">

    <!-- Open Graph Tags -->
    <meta property="og:title" content="Request a Quote - WriteNow Agency Services">
    <meta property="og:description" content="Get a personalized quote for your next project. Professional services tailored to your needs.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://writenowagency.com/services/form.php">
    <meta property="og:image" content="https://writenowagency.com/images/2.svg">

    <!-- Canonical URL -->
    <meta rel="canonical" href="https://writenowagency.com/services/form.php">
    
    <!-- External Resources -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="icon" href="../images/2.svg" type="image/x-icon">

    <!-- Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ContactPage",
        "name": "WriteNow Agency Quote Request",
        "description": "Request a quote for professional services",
        "url": "https://writenowagency.com/services/form.php",
        "mainEntity": {
            "@type": "Organization",
            "name": "WriteNow Agency",
            "contactPoint": [
                {
                    "@type": "ContactPoint",
                    "telephone": "+27-11-083-9898",
                    "contactType": "customer service",
                    "areaServed": "ZA",
                    "availableLanguage": ["English"]
                },
                {
                    "@type": "ContactPoint",
                    "telephone": "+1-310-598-3399",
                    "contactType": "customer service",
                    "areaServed": "US",
                    "availableLanguage": ["English"]
                }
            ]
        }
    }
    </script>

    <!-- BreadcrumbList Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "BreadcrumbList",
        "itemListElement": [{
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "https://writenowagency.com"
        },{
            "@type": "ListItem",
            "position": 2,
            "name": "Services",
            "item": "https://writenowagency.com/service.php"
        },{
            "@type": "ListItem",
            "position": 3,
            "name": "Request Quote",
            "item": "https://writenowagency.com/services/form.php"
        }]
    }
    </script>

    <style>
        :root {
            --primary-color: rgb(175, 0, 0);
            --secondary-color: rgb(175, 0, 0);
            --background-color: #f8f9fa;
            --text-color: #333;

        }

        body {
            background-color: var(--background-color);
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 10px;
            overflow-x: hidden;
        }

        .slideshow, .slideshow img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .slideshow img {
            object-fit: cover;
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }

        .slideshow img.active {
            opacity: 1;
        }

        .quote-container {
            width: 100%;
            max-width: 480px;
            max-height: 95vh;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            backdrop-filter: blur(5px);
            display: flex;
            flex-direction: column;
        }

        .quote-header {
            background-color: var(--primary-color);
            color: white;
            padding: 10px;
            text-align: center;
        }

        .quote-header h1 {
            margin: 0;
            font-size: 1.4rem;
            font-weight: 600;
        }

        .quote-header p {
            margin-top: 3px;
            font-size: 0.8rem;
            opacity: 0.9;
        }

        .quote-form {
            padding: 10px;
            overflow-y: auto;
            flex-grow: 1;
        }

        .form-group {
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            padding: 0.4rem;
            font-size: 0.9rem;
            width: 100%;
        }

        .form-label {
            font-size: 0.85rem;
            margin-bottom: 0.2rem;
        }

        textarea.form-control {
            height: 60px;
        }

        .btn-primary {
            padding: 0.4rem 1rem;
            font-size: 0.9rem;
            margin-top: 10px;
        }

        .quote-form form {
            display: flex;
            flex-direction: column;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.25rem rgba(0, 144, 158, 0.25);
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            transform: translateY(-2px);
        }

        .phone-input-group {
            display: flex;
            width: 100%;
        }

        .phone-input-group .form-control:first-child {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
            flex-basis: 20%;
            max-width: 75px;
        }

        .phone-input-group .form-control:last-child {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            flex-grow: 1;
        }

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid var(--primary-color);
            border-top: 5px solid var(--secondary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .toast-container, .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }

        .toast {
            background-color: white;
            color: var(--text-color);
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            margin-bottom: 10px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .toast.show {
            opacity: 1;
        }

        .toast-success {
            border-left: 4px solid #28a745;
        }

        .toast-error {
            border-left: 4px solid #dc3545;
        }
    </style>
</head>
<body>
    <div class="slideshow" id="slideshow">
        <!-- Images will be added here dynamically -->
    </div>
    
    <div class="quote-container">
        <div class="progress-bar" id="progressBar"></div>
        <div class="quote-header">
            <h1>Let's Get Started!</h1>
            <p>Fill out the form below, and we'll be in touch ASAP to help kickstart your project.</p>
            
            
        </div>
        <div class="quote-form">
            <form id="quoteForm">
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="mb-3">
                    <label for="country" class="form-label">Country</label>
                    <select class="form-select" id="country" name="country" required>
                        <option value="">Select a country</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <div class="phone-input-group">
                        <input type="text" class="form-control" id="countryCode" name="countryCode" readonly>
                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter your phone number" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="service" class="form-label">Service Interested In</label>
                    <input type="text" class="form-control" id="service" name="service" readonly>
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Additional Information</label>
                    <textarea class="form-control" id="message" name="message" rows="4" placeholder="Any additional information"></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-paper-plane me-2"></i>Submit Quote Request
                </button>
            </form>
        </div>
    </div>

    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>

    <div class="toast-container" id="toastContainer"></div>

    <script>
        // Slideshow functionality
        const slideshow = document.getElementById('slideshow');
        const imagePaths = [
            '../images/slideshow/10.png',
            '../images/slideshow/2.jpg',
            '../images/slideshow/1.jpeg',
          

            '../images/slideshow/18.jpeg',
            '../images/slideshow/23.jpg',
            '../images/slideshow/22.jpg',
            '../images/slideshow/5.jpg',
            '../images/slideshow/14.jpg',
            '../images/slideshow/12.jpeg',
            '../images/slideshow/19.jpeg',
      
            '../images/slideshow/13.jpg',

            '../images/slideshow/4.jpeg',
            '../images/slideshow/21.jpg',
            '../images/slideshow/16.jpeg',
        ];
        
        let currentImageIndex = 0;

        function loadImages() {
            imagePaths.forEach((path, index) => {
                const img = document.createElement('img');
                img.src = path;
                img.alt = `Slideshow image ${index + 1}`;
                if (index === 0) img.classList.add('active');
                slideshow.appendChild(img);
            });
        }

        function nextImage() {
            const images = slideshow.querySelectorAll('img');
            images[currentImageIndex].classList.remove('active');
            currentImageIndex = (currentImageIndex + 1) % images.length;
            images[currentImageIndex].classList.add('active');
        }

        loadImages();
        setInterval(nextImage, 5000); // Change image every 5 seconds

        // Global variable to store country data
        let countriesData = [];

        // Populate country dropdown and handle country selection
        const countrySelect = document.getElementById('country');
        const countryCodeInput = document.getElementById('countryCode');

        fetch('https://restcountries.com/v3.1/all')
            .then(response => response.json())
            .then(data => {
                countriesData = data;
                const countries = data.map(country => ({
                    name: country.name.common,
                    code: country.cca2,
                    phoneCode: country.idd.root + (country.idd.suffixes ? country.idd.suffixes[0] : '')
                })).sort((a, b) => a.name.localeCompare(b.name));

                countries.forEach(country => {
                    const option = document.createElement('option');
                    option.value = country.code;
                    option.textContent = country.name;
                    countrySelect.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error fetching countries:', error);
                showToast('Error loading countries. Please try again later.', 'error');
            });

        countrySelect.addEventListener('change', function() {
            const selectedCountry = countriesData.find(country => country.cca2 === this.value);
            if (selectedCountry) {
                const phoneCode = selectedCountry.idd.root + (selectedCountry.idd.suffixes ? selectedCountry.idd.suffixes[0] : '');
                countryCodeInput.value = phoneCode;
            }
        });

        // Pre-fill service from URL parameter
        const urlParams = new URLSearchParams(window.location.search);
        const serviceParam = urlParams.get('service');
        if (serviceParam) {
            document.getElementById('service').value = decodeURIComponent(serviceParam);
        }

        // Form submission handler
        document.getElementById('quoteForm').addEventListener('submit', function(e) {
            e.preventDefault();
            showLoading();

            const formData = new FormData(this);
            const data = {};
            formData.forEach((value, key) => {data[key] = value});

            // Add timestamp
            data['timestamp'] = new Date().toISOString();

            fetch('https://script.google.com/macros/s/AKfycbxsN1a_SfO8Vt3tG-Jo2wTHBGYUwRGhn9Vk5xShW6owKeDGrLVTAwZgX5YlyleZ4s0/exec', {
                method: 'POST',
                body: JSON.stringify(data),
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.result === 'success') {
                    showToast('Your quote request has been submitted successfully! We will contact you soon.', 'success');
                    this.reset();
                    updateProgressBar(0);
                } else {
                    throw new Error('Form submission failed');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                hideLoading();
                showToast('There was an error submitting your request. Please try again.', 'error');
            });
        });

        function showLoading() {
            document.getElementById('loadingOverlay').style.display = 'flex';
        }

        function hideLoading() {
            document.getElementById('loadingOverlay').style.display = 'none';
        }

        function showToast(message, type) {
            const toast = document.createElement('div');
            toast.classList.add('toast', `toast-${type}`);
            toast.textContent = message;
            document.getElementById('toastContainer').appendChild(toast);
            setTimeout(() => {
                toast.classList.add('show');
            }, 100);
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }, 5000);
        }

        // Form progress bar
        const formInputs = document.querySelectorAll('#quoteForm input, #quoteForm select, #quoteForm textarea');
        const progressBar = document.getElementById('progressBar');

        function updateProgressBar() {
            const totalFields = formInputs.length;
            let filledFields = 0;
            formInputs.forEach(input => {
                if (input.value.trim() !== '') {
                    filledFields++;
                }
            });
            const progress = (filledFields / totalFields) * 100;
            progressBar.style.width = `${progress}%`;
        }

        formInputs.forEach(input => {
            input.addEventListener('input', updateProgressBar);
        });

        // Initialize progress bar
        updateProgressBar();
    </script>
</body>
</html>