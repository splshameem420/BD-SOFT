<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * প্ল্যাটফর্ম লিস্ট (এক জায়গায় রাখা হয়েছে)
 */
function bd_soft_get_platforms() {
    return array( 'android', 'mac', 'ios', 'windows', 'linux', 'web', 'bot' );
}

// ১. কাস্টম কুয়েরি ভেরিয়েবল রেজিস্টার
function bd_soft_register_query_vars( $vars ) {
    $vars[] = 'platform_filter';
    $vars[] = 'bd_soft_resolve';
    return $vars;
}
add_filter( 'query_vars', 'bd_soft_register_query_vars' );

// ২. রিরাইট রুল
function bd_soft_register_rewrite_rules() {
    foreach ( bd_soft_get_platforms() as $platform ) {

        // /windows  => প্ল্যাটফর্ম ক্যাটাগরি পেজ
        add_rewrite_rule(
            '^' . $platform . '/?$',
            'index.php?category_name=' . $platform . '&platform_filter=' . $platform,
            'top'
        );

        // /windows/page/2
        add_rewrite_rule(
            '^' . $platform . '/page/([0-9]{1,})/?$',
            'index.php?category_name=' . $platform . '&paged=$matches[1]&platform_filter=' . $platform,
            'top'
        );

        // /windows/xxx/page/2  => সাব-ক্যাটাগরির পেজিনেশন
        add_rewrite_rule(
            '^' . $platform . '/([^/]+)/page/([0-9]{1,})/?$',
            'index.php?bd_soft_resolve=$matches[1]&paged=$matches[2]&platform_filter=' . $platform,
            'top'
        );

        // /windখাows/xxx  => আগে সাব-ক্যাটাগরি কিনা দে হবে, না হলে সিঙ্গেল পোস্ট
        add_rewrite_rule(
            '^' . $platform . '/([^/]+)/?$',
            'index.php?bd_soft_resolve=$matches[1]&platform_filter=' . $platform,
            'top'
        );
    }
}
add_action( 'init', 'bd_soft_register_rewrite_rules' );

// ৩. bd_soft_resolve কে সাব-ক্যাটাগরি বা পোস্টে রূপান্তর
function bd_soft_resolve_request( $qv ) {
    if ( empty( $qv['bd_soft_resolve'] ) ) {
        return $qv;
    }

    $slug = $qv['bd_soft_resolve'];
    unset( $qv['bd_soft_resolve'] );

    $term = get_term_by( 'slug', $slug, 'category' );

    if ( $term && ! is_wp_error( $term ) ) {
        // সাব-ক্যাটাগরি (যেমন /windows/software)
        $qv['category_name'] = $slug;
    } else {
        // সিঙ্গেল পোস্ট (যেমন /windows/pcxxx)
        $qv['name'] = $slug;
    }

    return $qv;
}
add_filter( 'request', 'bd_soft_resolve_request' );

// ৪. মেইন প্ল্যাটফর্ম ইউআরএল (/windows) এ ওয়ার্ডপ্রেসের অটো ট্রেইলিং স্ল্যাশ রিডাইরেক্ট বন্ধ করা
function bd_soft_remove_platform_trailing_slash( $redirect_url, $requested_url ) {
    $path = trim( parse_url( $requested_url, PHP_URL_PATH ), '/' );

    if ( in_array( $path, bd_soft_get_platforms(), true ) ) {
        return false;
    }
    return $redirect_url;
}
add_filter( 'redirect_canonical', 'bd_soft_remove_platform_trailing_slash', 10, 2 );


// ৫. পোস্টের লিংকে সবচেয়ে গভীর ক্যাটাগরি ব্যবহার (windows/software/audio)
function bd_soft_deepest_category( $cat, $cats, $post ) {
    $deepest = $cat;
    $max     = -1;

    foreach ( $cats as $c ) {
        $depth = count( get_ancestors( $c->term_id, 'category' ) );
        if ( $depth > $max ) {
            $max     = $depth;
            $deepest = $c;
        }
    }
    return $deepest;
}
add_filter( 'post_link_category', 'bd_soft_deepest_category', 10, 3 );