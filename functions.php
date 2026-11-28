<?php
// Theme Functions File for bd Soft Theme
function bd_soft_main() { 
    // WordPress Content Support & Menus
    add_theme_support( 'title-tag' ); 
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'height'      => 40,
        'width'       => 160,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
}
add_action( 'after_setup_theme', 'bd_soft_main' );

// Include the Assets file
function bd_soft_assets() {

    // CSS, Font Awesome, and JS Enqueue
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0' );

    //bd Soft Main Stylesheet
    wp_enqueue_style( 'bd_soft-main', get_stylesheet_uri() );

    // Enqueue Styles
    wp_enqueue_style( 'bd-soft-header', get_template_directory_uri() . '/assets/css/header.css', array(), null );

    // Drwaer Menu Stylesheet
    wp_enqueue_style( 'bd-soft-drawer-menu', get_template_directory_uri() . '/assets/css/drawer-menu.css', array(), null );

    // Search Section Stylesheet
    wp_enqueue_style( 'bd-soft-search', get_template_directory_uri() . '/assets/css/search-s.css', array(), null );

    // Sub Header Stylesheet
    wp_enqueue_style( 'bd-soft-sub-header', get_template_directory_uri() . '/assets/css/sub-head.css', array(), null );

    //top-cat-bar Stylesheet
    wp_enqueue_style( 'bd-soft-top-cat-bar', get_template_directory_uri() . '/assets/css/top-cat-bar.css', array(), null );

    // Footer Stylesheet
    wp_enqueue_style( 'bd-soft-footer', get_template_directory_uri() . '/assets/css/footer.css', array(), null );

    // Search Results Page Stylesheet
    wp_enqueue_style( 'bd-soft-search-results', get_template_directory_uri() . '/assets/css/search.css', array(), null );

    // Front Page Stylesheet
    wp_enqueue_style( 'bd-soft-front-page', get_template_directory_uri() . '/assets/css/front-page.css', array(), null );

    // Header Scripts 
    wp_enqueue_script( 'bd_soft-header-script', get_template_directory_uri() . '/assets/js/header.js', array(), null, true );

    // top-cat-bar Scripts
    wp_enqueue_script( 'bd_soft-top-cat-bar-script', get_template_directory_uri() . '/assets/js/top-cat-bar.js', array(), null, true );

    // Footer Scripts
    wp_enqueue_script( 'bd_soft-footer-script', get_template_directory_uri() . '/assets/js/footer.js', array(), null, true );
}
add_action( 'wp_enqueue_scripts', 'bd_soft_assets' );

// Include the rewrite rules file

$bd_soft_includes = array(
    'rewrite-rules.php',
    'homepage-sections.php',
    'ads-settings.php',
    'auto-ads-helper.php',
    'ads-blocker-checker.php',
    'visitor-tracker-logic.php',
    'visitor-gate.php',
);
foreach ( $bd_soft_includes as $bd_soft_file ) {
    $bd_soft_path = get_template_directory() . '/inc/' . $bd_soft_file;
    if ( file_exists( $bd_soft_path ) ) {
        require_once $bd_soft_path;
    }
}
unset( $bd_soft_includes, $bd_soft_file );

// Remove Category Url Section
function bd_soft_category_link( $link ) {
    return str_replace( '/category/', '/', $link );
}
add_filter( 'category_link', 'bd_soft_category_link' );

// Sub Category Rewrite Rules Section
function bd_soft_category_rewrite_rules( $rules ) {
    $new_rules  = array();
    $categories = get_categories( array( 'hide_empty' => false ) );

    foreach ( $categories as $cat ) {
        $path = get_category_parents( $cat->term_id, false, '/', true );

        if ( is_wp_error( $path ) || empty( $path ) ) {
            continue;
        }
        $path = trim( $path, '/' );

        $new_rules[ '(' . $path . ')/feed/(feed|rdf|rss|rss2|atom)/?$' ] = 'index.php?category_name=$matches[1]&feed=$matches[2]';
        $new_rules[ '(' . $path . ')/page/?([0-9]{1,})/?$' ]             = 'index.php?category_name=$matches[1]&paged=$matches[2]';
        $new_rules[ '(' . $path . ')/?$' ]                               = 'index.php?category_name=$matches[1]';
    }

    return $new_rules + $rules;
}
add_filter( 'category_rewrite_rules', 'bd_soft_category_rewrite_rules' );

// ৩. Category Creation, Editing, and Deletion Hooks: Whenever a category is created, edited, or deleted, we flush the rewrite rules to ensure that the new rules take effect immediately. This prevents 404 errors for newly created categories or changes in category slugs.
function bd_soft_flush_on_category_change() {
    flush_rewrite_rules();
}
add_action( 'created_category', 'bd_soft_flush_on_category_change' );
add_action( 'edited_category', 'bd_soft_flush_on_category_change' );
add_action( 'delete_category', 'bd_soft_flush_on_category_change' );

// Category To 301 Redirect Section
function bd_soft_redirect_old_category_urls() {
    if ( ! is_category() ) {
        return;
    }
    $path = trim( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ), '/' );
    if ( strpos( $path, 'category/' ) === 0 ) {
        wp_safe_redirect( get_category_link( get_queried_object_id() ), 301 );
        exit;
    }
}
add_action( 'template_redirect', 'bd_soft_redirect_old_category_urls' );

// Custom Search Rewrite Rules Section
function custom_search_rewrite_rules() {
    add_rewrite_rule('^search/(.+?)/?$', 'index.php?s=$matches[1]', 'top');
}
add_action('init', 'custom_search_rewrite_rules');

// Search URL Redirection Section: This function checks if the current page is a search results page and if the search query parameter is present. If both conditions are met, it redirects the user to a cleaner URL format for search results, which is /search/{query}. This improves the readability and SEO of the search result URLs.
function change_search_url_to_clean() {
    if ( is_search() && ! empty( $_GET['s'] ) ) {
        wp_redirect( home_url( '/search/' . urlencode( get_query_var( 's' ) ) ) );
        exit();
    }
}
add_action( 'template_redirect', 'change_search_url_to_clean' );

