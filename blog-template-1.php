    <article class="blog-post template-1" data-post-id="<?php echo $blog['id']; ?>">
        <div class="post-content">
            <h2 class="post-title"><?php echo htmlspecialchars($blog['title']); ?></h2>
            <div class="post-meta">
                <span class="post-date"><?php echo date('F j, Y', strtotime($blog['date_created'])); ?></span>
                <span class="post-author"><?php echo htmlspecialchars($blog['author']); ?></span>
            </div>
            <div class="post-summary">
                <p><?php echo nl2br(htmlspecialchars($blog['summary'])); ?></p>
            </div>
            <div class="post-actions">
                <button class="read-more-btn">Read More</button>
                <div class="social-share">
                    <button class="share-btn"><i class="fas fa-share-alt"></i></button>
                    <div class="share-options">
                        <a href="#" class="twitter-share"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="facebook-share"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="linkedin-share"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </article>