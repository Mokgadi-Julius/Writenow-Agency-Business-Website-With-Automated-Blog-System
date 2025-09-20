
//blogs.js file
document.addEventListener('DOMContentLoaded', function() {
    // Public blog functionality
    const blogCards = document.querySelectorAll('.blog-card');
    const paginationLinks = document.querySelectorAll('.pagination-link');

    // Add hover effect to blog cards
    blogCards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translateY(-5px)';
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translateY(0)';
        });
    });

    // Handle pagination clicks
    paginationLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const page = link.getAttribute('data-page');
            loadBlogPage(page);
        });
    });

    function loadBlogPage(page) {
        fetch(`blog.php?page=${page}`)
            .then(response => response.text())
            .then(html => {
                document.querySelector('.blog-container').innerHTML = html;
            })
            .catch(error => console.error('Error loading blog page:', error));
    }

    // Lazy loading images
    const lazyImages = document.querySelectorAll('.lazy-image');
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy-image');
                imageObserver.unobserve(img);
            }
        });
    });

    lazyImages.forEach(img => imageObserver.observe(img));

    // Share buttons functionality
    const shareButtons = document.querySelectorAll('.share-button');
    shareButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            const url = button.getAttribute('data-url');
            const platform = button.getAttribute('data-platform');
            sharePost(url, platform);
        });
    });

    function sharePost(url, platform) {
        let shareUrl;
        switch (platform) {
            case 'facebook':
                shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`;
                break;
            case 'twitter':
                shareUrl = `https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}`;
                break;
            case 'linkedin':
                shareUrl = `https://www.linkedin.com/shareArticle?mini=true&url=${encodeURIComponent(url)}`;
                break;
        }
        window.open(shareUrl, '_blank', 'width=600,height=400');
    }
});