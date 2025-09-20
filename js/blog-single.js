// File: js/blog-single.js
document.addEventListener('DOMContentLoaded', function() {
    // Progress bar functionality
    window.addEventListener('scroll', function() {
        const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (winScroll / height) * 100;
        document.querySelector(".progress-bar").style.width = scrolled + "%";
    });

    // Comment form handling
    const commentForm = document.getElementById('commentForm');
    const messageDiv = document.getElementById('commentMessage');
    
    if (commentForm && messageDiv) {
        // Remove any existing listeners
        const newForm = commentForm.cloneNode(true);
        commentForm.parentNode.replaceChild(newForm, commentForm);
        
        newForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitButton = this.querySelector('button[type="submit"]');
            submitButton.disabled = true;
            
            try {
                const formData = new FormData(this);
                
                const response = await fetch('ajax/handle_comment.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                messageDiv.textContent = result.message;
                messageDiv.className = `alert ${result.success ? 'alert-success' : 'alert-danger'}`;
                messageDiv.style.display = 'block';

                if (result.success) {
                    this.reset();
                    const characterCount = document.querySelector('.character-count');
                    if (characterCount) {
                        characterCount.textContent = '0/1000';
                    }
                    
                    setTimeout(() => {
                        messageDiv.style.display = 'none';
                    }, 5000);
                }
            } catch (error) {
                console.error('Error:', error);
                messageDiv.textContent = 'An error occurred. Please try again.';
                messageDiv.className = 'alert alert-danger';
                messageDiv.style.display = 'block';
            } finally {
                setTimeout(() => {
                    submitButton.disabled = false;
                }, 2000);
            }
        });

        // Character count
        const textarea = newForm.querySelector('textarea[name="content"]');
        const characterCount = newForm.querySelector('.character-count');
        
        if (textarea && characterCount) {
            textarea.addEventListener('input', function() {
                const count = this.value.length;
                characterCount.textContent = `${count}/1000`;
                characterCount.style.color = count >= 900 ? '#c41e3a' : '';
            });
        }
    }

    // Social Share Functionality
    document.querySelectorAll('.share-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const url = window.location.href;
            const title = document.querySelector('h1').textContent;
            
            const shareData = {
                'twitter': `https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(title)}`,
                'facebook': `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`,
                'linkedin': `https://www.linkedin.com/shareArticle?mini=true&url=${encodeURIComponent(url)}&title=${encodeURIComponent(title)}`,
                'whatsapp': `https://wa.me/?text=${encodeURIComponent(title + ' ' + url)}`,
                'copy': null
            };

            const platform = this.dataset.share;
            if (platform === 'copy') {
                navigator.clipboard.writeText(url).then(() => {
                    const originalHTML = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-check"></i>';
                    setTimeout(() => {
                        this.innerHTML = originalHTML;
                    }, 2000);
                });
            } else {
                window.open(shareData[platform], '_blank');
            }
        });
    });

    // Image lightbox functionality
    function openLightbox(element) {
        const img = element.querySelector('img');
        const lightbox = document.createElement('div');
        lightbox.className = 'lightbox';
        lightbox.innerHTML = `
            <div class="lightbox-content">
                <img src="${img.src}" alt="${img.alt}">
                <button class="close-lightbox">&times;</button>
            </div>
        `;
        document.body.appendChild(lightbox);
        document.body.style.overflow = 'hidden';

        lightbox.addEventListener('click', function(e) {
            if (e.target.className === 'lightbox' || e.target.className === 'close-lightbox') {
                this.remove();
                document.body.style.overflow = '';
            }
        });
    }

    // Add lightbox click handlers
    document.querySelectorAll('.gallery-item').forEach(item => {
        item.addEventListener('click', function() {
            openLightbox(this);
        });
    });

    // Close lightbox on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const lightbox = document.querySelector('.lightbox');
            if (lightbox) {
                lightbox.remove();
                document.body.style.overflow = '';
            }
        }
    });
});

// File: js/blogs.js
document.addEventListener('DOMContentLoaded', function() {
    // Your existing blogs.js code can remain the same
    // Since it handles different functionality for the blog listing page
});