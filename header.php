<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
$user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? strtolower($_SERVER['HTTP_USER_AGENT']) : '';
$current_url = strtolower($_SERVER['REQUEST_URI']);

$active_os = '';

if ( strpos($current_url, 'android') !== false ) {
    $active_os = 'android';
} elseif ( strpos($current_url, 'ios') !== false ) {
    $active_os = 'ios';
} elseif ( strpos($current_url, 'mac') !== false ) {
    $active_os = 'mac';
} elseif ( strpos($current_url, 'windows') !== false ) {
    $active_os = 'windows';
} elseif ( strpos($current_url, 'linux') !== false ) {
    $active_os = 'linux';
} elseif ( strpos($current_url, 'web') !== false ) {
    $active_os = 'web';
} elseif ( strpos($current_url, 'bot') !== false ) {
    $active_os = 'bot';
} else {
    if ( strpos($user_agent, 'android') !== false ) {
        $active_os = 'android';
    } elseif ( strpos($user_agent, 'iphone') !== false || strpos($user_agent, 'ipad') !== false || strpos($user_agent, 'ipod') !== false ) {
        $active_os = 'ios';
    } elseif ( strpos($user_agent, 'macintosh') !== false || strpos($user_agent, 'mac os') !== false ) {
        $active_os = 'mac';
    } elseif ( strpos($user_agent, 'windows') !== false ) {
        $active_os = 'windows';
    } elseif ( strpos($user_agent, 'linux') !== false ) {
        $active_os = 'linux';
    } elseif ( strpos($user_agent, 'bot') !== false ) {
        $active_os = 'bot';
    }
}
?>

<?php get_template_part( 'TEMPLATE/top-cat-bar', null, array( 'active_os' => $active_os ) ); ?>

<header class="bd-soft-header">
    <div class="header-container">

        <!-- Header Left -->
        <div class="header-left">
            <button class="menu-toggle" id="menuBtn" aria-label="Menu">
                <i class="fa-solid fa-bars"></i>
            </button>

            <!-- Logo section -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <div class="logo-icon">
                        <i class="fa-solid fa-arrow-down"></i>
                    </div>
                    <div class="logo-text"><?php bloginfo( 'name' ); ?></div>
                <?php endif; ?>
            </a>
            
        </div>

        <!-- Navigation Menu -->
        <nav class="platform-nav">
            <a href="<?php echo esc_url( home_url( '/android' ) ); ?>" class="platform-link <?php echo $active_os === 'android' ? 'active' : ''; ?>">
                <i class="fa-brands fa-android"></i> Android
            </a>
            <a href="<?php echo esc_url( home_url( '/ios' ) ); ?>" class="platform-link <?php echo $active_os === 'ios' ? 'active' : ''; ?>">
                <i class="fa-brands fa-apple"></i> iOS
            </a>
            <a href="<?php echo esc_url( home_url( '/mac' ) ); ?>" class="platform-link <?php echo $active_os === 'mac' ? 'active' : ''; ?>">
                <i class="fa-brands fa-apple"></i> Mac
            </a>
            <a href="<?php echo esc_url( home_url( '/windows' ) ); ?>" class="platform-link <?php echo $active_os === 'windows' ? 'active' : ''; ?>">
                <i class="fa-brands fa-windows"></i> Windows
            </a>
            <a href="<?php echo esc_url( home_url( '/linux' ) ); ?>" class="platform-link <?php echo $active_os === 'linux' ? 'active' : ''; ?>">
                <i class="fa-brands fa-linux"></i> Linux
            </a>
            <a href="<?php echo esc_url( home_url( '/web' ) ); ?>" class="platform-link <?php echo $active_os === 'web' ? 'active' : ''; ?>">
                <i class="fa-solid fa-globe"></i> Web
            </a>
            <a href="<?php echo esc_url( home_url( '/bot' ) ); ?>" class="platform-link <?php echo $active_os === 'bot' ? 'active' : ''; ?>">
                <i class="fa-solid fa-robot"></i> Bot
            </a>
        </nav>

        <!-- Right Header -->
        <div class="header-right">
            <?php if ( is_user_logged_in() ) : 
                $current_user = wp_get_current_user();
            ?>
            <a href="<?php echo esc_url( admin_url( 'profile.php' ) ); ?>" class="user-btn">
                <i class="fa-solid fa-user-check"></i>
                <span><?php echo esc_html( $current_user->display_name ); ?></span>
            </a>

            <?php else : ?>
                <a href="<?php echo esc_url( wp_login_url() ); ?>" class="user-btn">
                    <i class="fa-solid fa-user"></i>
                    <span>Log In</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<?php get_template_part( 'TEMPLATE/sub-head', null, array( 'active_os' => $active_os ) ); ?>
<?php get_template_part( 'TEMPLATE/search-s' ); ?>
<?php get_template_part( 'TEMPLATE/drawer-menu' ); ?>