<?php
// Disable error reporting to prevent errors from interfering with XML output
ini_set('display_errors', 0);
error_reporting(0);

require_once 'config.php';

function generateBlogSitemap() {
    global $pdo;

    // Set the content type to XML
    header('Content-Type: application/xml; charset=utf-8');

    // Fetch all published blog posts
    $stmt = $pdo->prepare("
        SELECT id, title, date_created 
        FROM blogs 
        WHERE status = 'published' 
        ORDER BY date_created DESC
    ");
    $stmt->execute();
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

    // Add the main blog page
    $xml .= "\t<url>\n";
    $xml .= "\t\t<loc>https://writenowagency.com/blog.php</loc>\n";
    $xml .= "\t\t<lastmod>" . date('Y-m-d') . "</lastmod>\n";
    $xml .= "\t\t<changefreq>daily</changefreq>\n";
    $xml .= "\t\t<priority>0.8</priority>\n";
    $xml .= "\t</url>\n";

    // Add individual blog posts
    foreach ($blogs as $blog) {
        $xml .= "\t<url>\n";
        $xml .= "\t\t<loc>https://writenowagency.com/blog-single.php?id=" . $blog['id'] . "</loc>\n";
        $xml .= "\t\t<lastmod>" . date('Y-m-d', strtotime($blog['date_created'])) . "</lastmod>\n";
        $xml .= "\t\t<changefreq>weekly</changefreq>\n";
        $xml .= "\t\t<priority>0.7</priority>\n";
        $xml .= "\t</url>\n";
    }

    $xml .= "</urlset>";

    return $xml;
}

// Function to merge blog sitemap with main sitemap
function mergeSitemaps() {
    // Check if main sitemap exists
    if (file_exists('sitemap.xml')) {
        // Read the main sitemap content
        $mainSitemap = file_get_contents('sitemap.xml');
        
        // Remove the closing tag
        $mainSitemap = str_replace('</urlset>', '', $mainSitemap);

        // Get blog sitemap content without the XML declaration and opening urlset tag
        $blogSitemap = generateBlogSitemap();
        $blogSitemap = preg_replace('/<\?xml.*?\?>\s*/', '', $blogSitemap);
        $blogSitemap = preg_replace('/<urlset[^>]*>\s*/', '', $blogSitemap);

        // Combine them
        $combinedSitemap = $mainSitemap . $blogSitemap;

        // Add the closing tag
        $combinedSitemap .= '</urlset>';

        return $combinedSitemap;
    } else {
        // If the main sitemap does not exist, just use the blog sitemap
        return generateBlogSitemap();
    }
}

// Save the combined sitemap
function saveCombinedSitemap() {
    $combined = mergeSitemaps();
    file_put_contents('sitemap.xml', $combined);
}

// Create separate blog sitemap
function saveBlogSitemap() {
    $blogSitemap = generateBlogSitemap();
    file_put_contents('blog-sitemap.xml', $blogSitemap);
}

// Uncomment one of the following lines depending on your requirement

// Update the main sitemap with combined sitemaps
saveCombinedSitemap();

// Or create a separate blog sitemap
// saveBlogSitemap();

// Output the generated sitemap directly for debugging purposes
echo generateBlogSitemap();
?>
