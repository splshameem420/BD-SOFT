<?php
add_action( 'wp_footer', function() {
    if ( is_404() || is_page( array( 'privacy-policy', 'dmca', 'contact', 'about' ) ) ) {
        return;
    }

    $native_code = '';
    $banner_code = '';

    if ( function_exists( 'bd_soft_ads' ) ) {
        ob_start();
        bd_soft_ads( 'native' );
        $native_code = trim( ob_get_clean() );

        ob_start();
        bd_soft_ads( 'banner' );
        $banner_code = trim( ob_get_clean() );
    }
    ?>
    <script>
    window.BDSOFT_ADS = {
        native: <?php echo wp_json_encode( $native_code ); ?>,
        banner: <?php echo wp_json_encode( $banner_code ); ?>
    };
    </script>
    <script src="<?php echo esc_url( get_template_directory_uri() . '/assets/js/auto-ads.js' ); ?>" defer></script>
    <?php
}, 99 );