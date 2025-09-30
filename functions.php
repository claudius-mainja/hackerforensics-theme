<?php
/**
 * HackerForensics Solutions Theme Functions
 */

// Theme setup
function hackerforensics_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');
    
    // Let WordPress manage the document title
    add_theme_support('title-tag');
    
    // Enable support for Post Thumbnails on posts and pages
    add_theme_support('post-thumbnails');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'hackerforensics'),
    ));
    
    // Switch default core markup to output valid HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
}
add_action('after_setup_theme', 'hackerforensics_setup');

// Enqueue scripts and styles
function hackerforensics_scripts() {
    // Google Fonts
    wp_enqueue_style('hackerforensics-fonts', 'https://fonts.googleapis.com/css2?family=DM+Serif+Text:ital@0;1&family=Montserrat:wght@300;400;500;600;700&display=swap', array(), null);
    
    // Tailwind CSS from CDN
    wp_enqueue_script('tailwind-cdn', 'https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4', array(), null, false);
    
    // Theme stylesheet
    wp_enqueue_style('hackerforensics-style', get_stylesheet_uri(), array(), '1.0.0');
    
    // Theme scripts
    wp_enqueue_script('hackerforensics-scripts', get_template_directory_uri() . '/js/scripts.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'hackerforensics_scripts');

// Add SEO meta tags
function hackerforensics_add_meta_tags() {
    ?>
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <meta name="keywords" content="cybersecurity Zimbabwe, digital forensics Zimbabwe, cyber security company Zimbabwe, penetration testing Zimbabwe, incident response Zimbabwe">
    <meta name="robots" content="index, follow">
    <meta name="author" content="HackerForensics Solutions">
    <meta name="language" content="English">
    <meta name="geo.region" content="ZW">
    <meta name="geo.country" content="Zimbabwe">
    <meta name="theme-color" content="#1e40af">
    
    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo esc_url(home_url('/')); ?>">
    <meta property="og:title" content="<?php bloginfo('name'); ?>">
    <meta property="og:description" content="<?php bloginfo('description'); ?>">
    <meta property="og:image" content="<?php echo get_template_directory_uri(); ?>/NewLogo_icon.png">
    <meta property="og:site_name" content="<?php bloginfo('name'); ?>">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo esc_url(home_url('/')); ?>">
    <meta property="twitter:title" content="<?php bloginfo('name'); ?>">
    <meta property="twitter:description" content="<?php bloginfo('description'); ?>">
    <meta property="twitter:image" content="<?php echo get_template_directory_uri(); ?>/NewLogo_icon.png">
    
    <link rel="canonical" href="<?php echo esc_url(home_url('/')); ?>">
    <?php
}
add_action('wp_head', 'hackerforensics_add_meta_tags');

// Add structured data for SEO
function hackerforensics_structured_data() {
    ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "HackerForensics Solutions",
      "url": "<?php echo esc_url(home_url('/')); ?>",
      "logo": "<?php echo get_template_directory_uri(); ?>/NewLogo_icon.png",
      "email": "info@hackersforensics.co.zw",
      "address": {
        "@type": "PostalAddress",
        "addressCountry": "Zimbabwe"
      },
      "contactPoint": [
        {
          "@type": "ContactPoint",
          "email": "info@hackersforensics.co.zw",
          "contactType": "customer service"
        }
      ]
    }
    </script>
    <?php
}
add_action('wp_footer', 'hackerforensics_structured_data');