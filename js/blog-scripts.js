
//blog-scripts.js file
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scrolling for pagination links
    initPagination();

    function initPagination() {
        const paginationLinks = document.querySelectorAll('.pagination a');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const href = this.getAttribute('href');
                if (!href) return;
                
                const page = new URLSearchParams(href).get('page');
                if (page) {
                    history.pushState(null, '', href);
                    loadBlogPage(page);
                }
            });
        });
    }

    // Function to load blog page content
    function loadBlogPage(page) {
        const loadingIndicator = showLoadingIndicator();
        
        fetch(`blog.php?page=${page}`)
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                
                // Update content
                document.querySelector('.blog-grid').innerHTML = 
                    doc.querySelector('.blog-grid').innerHTML;
                document.querySelector('.pagination').innerHTML = 
                    doc.querySelector('.pagination').innerHTML;
                
                // Reinitialize pagination events
                initPagination();
                
                // Smooth scroll to top
                window.scrollTo({top: 0, behavior: 'smooth'});
                
                // Initialize other features
                initLazyLoading();
                initPostAnimations();
                
                // Remove loading indicator
                hideLoadingIndicator(loadingIndicator);
            })
            .catch(error => {
                console.error('Error:', error);
                hideLoadingIndicator(loadingIndicator);
                showErrorMessage('Failed to load page. Please try again.');
            });
    }

    // Loading indicator functions
    function showLoadingIndicator() {
        const indicator = document.createElement('div');
        indicator.className = 'loading-indicator';
        indicator.innerHTML = '<div class="spinner"></div>';
        document.body.appendChild(indicator);
        return indicator;
    }

    function hideLoadingIndicator(indicator) {
        if (indicator && indicator.parentElement) {
            indicator.parentElement.removeChild(indicator);
        }
    }

    function showErrorMessage(message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.textContent = message;
        document.querySelector('.blog-grid').insertAdjacentElement('beforebegin', errorDiv);
        setTimeout(() => {
            errorDiv.remove();
        }, 3000);
    }

    // Existing functions remain the same
    function initLazyLoading() {
        const images = document.querySelectorAll('img[data-src]');
        const config = {
            rootMargin: '0px 0px 50px 0px',
            threshold: 0
        };

        let observer = new IntersectionObserver(function(entries, self) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    preloadImage(entry.target);
                    self.unobserve(entry.target);
                }
            });
        }, config);

        images.forEach(image => {
            observer.observe(image);
        });
    }

    function preloadImage(img) {
        const src = img.getAttribute('data-src');
        if (!src) return;
        img.src = src;
        img.classList.add('fade-in');
    }

    function initPostAnimations() {
        const blogPosts = document.querySelectorAll('.blog-post');
        blogPosts.forEach(post => {
            post.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
            });
            post.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    }

    // Initialize everything
    initLazyLoading();
    initPostAnimations();
});