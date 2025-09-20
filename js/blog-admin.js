//blog-admin.js"
document.addEventListener('DOMContentLoaded', function() {
    const addBlogForm = document.getElementById('addBlogForm');
    const blogsList = document.getElementById('blogsList');
    const blogTemplateSelect = document.getElementById('blogTemplate');
    const image1Field = document.getElementById('blogImage1');
    const image2Field = document.getElementById('blogImage2');

    if (addBlogForm) {
        addBlogForm.addEventListener('submit', function(e) {
            e.preventDefault();
            if (validateBlogForm()) {
                const formData = new FormData(this);
                
                fetch('create_blog.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Blog added successfully');
                        location.reload();
                    } else {
                        alert('Error adding blog: ' + data.message);
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        });
    }

    if (blogsList) {
        blogsList.addEventListener('click', function(e) {
            if (e.target.classList.contains('delete-btn')) {
                e.preventDefault();
                const blogId = e.target.dataset.id;
                if (confirm('Are you sure you want to delete this blog?')) {
                    fetch(`delete_blog.php?id=${blogId}`, {
                        method: 'GET'
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Blog deleted successfully');
                            e.target.closest('tr').remove();
                        } else {
                            alert('Error deleting blog: ' + data.message);
                        }
                    })
                    .catch(error => console.error('Error:', error));
                }
            }
        });
    }

    if (blogTemplateSelect) {
        blogTemplateSelect.addEventListener('change', function() {
            const selectedTemplate = this.value;
            if (selectedTemplate === '1') {
                image1Field.style.display = 'none';
                image2Field.style.display = 'none';
            } else if (selectedTemplate === '2') {
                image1Field.style.display = 'block';
                image2Field.style.display = 'none';
            } else if (selectedTemplate === '3') {
                image1Field.style.display = 'block';
                image2Field.style.display = 'block';
            }
        });

        // Trigger the change event on page load to set initial state
        blogTemplateSelect.dispatchEvent(new Event('change'));
    }

    function validateBlogForm() {
        const title = document.getElementById('blogTitle').value.trim();
        const content = document.getElementById('blogContent').value.trim();
        const summary = document.getElementById('blogSummary').value.trim();
        const template = document.getElementById('blogTemplate').value;
        const image1 = document.getElementById('blogImage1').files[0];
        const image2 = document.getElementById('blogImage2').files[0];

        if (title.length < 5 || title.length > 100) {
            alert('Blog title must be between 5 and 100 characters.');
            return false;
        }

        if (content.length < 50) {
            alert('Blog content must be at least 50 characters long.');
            return false;
        }

        if (summary.length < 10 || summary.length > 400) {
            alert('Blog summary must be between 10 and 400 characters.');
            return false;
        }

        if (template === '2' && !image1) {
            alert('Please select an image for the one-image template.');
            return false;
        }

        return true;
    }
});