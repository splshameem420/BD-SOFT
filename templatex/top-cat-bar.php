<?php
/**
 * Template Part: Top Category Bar (TEMPLATE/top-cat-bar.php)
 * - Home page: Shows all 3rd grade categories (excluding Parents & Subs).
 * - Platform page: Shows 3rd grade categories under that specific platform.
 * - Empty: Returns nothing (display: none) if no 3rd grade categories exist.
 */

$active_os   = isset( $args['active_os'] ) ? $args['active_os'] : '';
$current_cat = get_queried_object();

// ১. সমস্ত রুট প্যারেন্ট ক্যাটাগরি (যেমন: Windows, Android) এবং ডিফল্ট Uncategorized (ID 1) বের করা
$root_parents = get_categories( array(
    'parent'     => 0,
    'hide_empty' => false,
    'fields'     => 'ids',
) );

$exclude_ids = is_array( $root_parents ) ? $root_parents : array();
$exclude_ids[] = 1; // Uncategorized বাদ দেওয়া হলো

// ২. সমস্ত সাব-ক্যাটাগরি (লেভেল ২: যেমন Software, Games) বের করে এক্সক্লুড লিস্টে যোগ করা
$all_subs = array();
if ( ! empty( $root_parents ) ) {
    foreach ( $root_parents as $r_id ) {
        $sub_cats = get_categories( array(
            'parent'     => $r_id,
            'hide_empty' => false,
            'fields'     => 'ids',
        ) );
        if ( ! empty( $sub_cats ) ) {
            $all_subs = array_merge( $all_subs, $sub_cats );
            $exclude_ids = array_merge( $exclude_ids, $sub_cats );
        }
    }
}

// ৩. বর্তমানে কোন প্ল্যাটফর্ম বা প্যারেন্ট ক্যাটাগরি অ্যাক্টিভ আছে তা নির্ধারণ করা
$active_parent_id = 0;

if ( ! is_front_page() && ! is_home() ) {
    if ( is_category() && $current_cat && isset( $current_cat->term_id ) ) {
        $ancestors = get_ancestors( $current_cat->term_id, 'category' );
        if ( ! empty( $ancestors ) ) {
            // যদি এটি সাব বা চাইল্ড ক্যাটাগরি হয়, তবে এর মূল রুট প্যারেন্ট আইডি বের করা
            $active_parent_id = end( $ancestors );
        } else {
            // যদি ইউজার সরাসরি রুট প্যারেন্ট পেজে থাকে (যেমন /windows)
            $active_parent_id = $current_cat->term_id;
        }
    } elseif ( ! empty( $active_os ) ) {
        $parent_term = get_term_by( 'slug', $active_os, 'category' );
        if ( $parent_term && ! is_wp_error( $parent_term ) ) {
            $active_parent_id = $parent_term->term_id;
        }
    }
}

// ৪. ক্যাটাগরি ফেচ করার আর্গুমেন্ট তৈরি
$cat_args = array(
    'hide_empty' => false,
    'orderby'    => 'name',
    'order'      => 'ASC',
);

if ( is_front_page() || is_home() ) {
    // হোমপেজে থাকলে: প্যারেন্ট এবং সাব ক্যাটাগরি বাদ দিয়ে বাকি সব (৩য় লেভেল বা তদূর্ধ্ব) দেখাবে
    $cat_args['exclude'] = array_unique( $exclude_ids );
} else {
    // প্ল্যাটফর্ম পেজে থাকলে: শুধু ওই নির্দিষ্ট রুট প্যারেন্টের আন্ডারে থাকা চাইল্ড ক্যাটাগরিগুলো নেবে
    if ( $active_parent_id > 0 ) {
        $cat_args['child_of'] = $active_parent_id;
    } else {
        return; // কোনো ম্যাচ না করলে কিছু দেখাবে না
    }
}

$categories = get_categories( $cat_args );

// ৫. ফিল্টার করার পর যদি ক্যাটাগরি লিস্ট ফাঁকা হয় বা প্যারেন্ট/সাব ক্যাটাগরি চলে আসে, তবে সেগুলোকে ছেঁটে ফেলা
$valid_categories = array();
if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
    foreach ( $categories as $cat ) {
        // রুট প্যারেন্ট বা ডিরেক্ট সাব-ক্যাটাগরি হলে সেগুলো বাদ দেবো
        if ( $cat->parent == 0 || in_array( $cat->term_id, $root_parents ) || in_array( $cat->term_id, $all_subs ) ) {
            continue;
        }
        
        // যদি প্ল্যাটফর্ম পেজে থাকে, তবে নিশ্চিত করব যে ক্যাটাগরিগুলো ওই অ্যাক্টিভ প্যারেন্টের আন্ডারেই আছে কিনা
        if ( ! is_front_page() && ! is_home() && $active_parent_id > 0 ) {
            $cat_ancestors = get_ancestors( $cat->term_id, 'category' );
            if ( empty( $cat_ancestors ) || ! in_array( $active_parent_id, $cat_ancestors ) ) {
                continue;
            }
        }

        $valid_categories[] = $cat;
    }
}

// ৬. যদি কোনো ৩য় লেভেলের ক্যাটাগরি না থাকে, তবে বারটি সম্পূর্ণ হাইড (display: none) থাকবে
if ( empty( $valid_categories ) ) {
    return;
}
?>

<div class="top-cat-bar-wrapper">
    <div class="top-cat-container">
        <!-- বাম পাশের অ্যারো -->
        <button type="button" class="top-cat-arrow left-arrow" id="topCatPrev" aria-label="Scroll Left">
            <i class="fa-solid fa-chevron-left"></i>
        </button>

        <!-- স্ক্রল ও ড্র্যাগ করার ট্র্যাক -->
        <div class="top-cat-track" id="topCatTrack">
            <?php foreach ( $valid_categories as $cat ) : 
                $is_active = ( is_category( $cat->term_id ) || ( isset( $current_cat->term_id ) && $current_cat->term_id == $cat->term_id ) ) ? 'active' : '';
            ?>
                <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="top-cat-chip <?php echo $is_active; ?>" draggable="false">
                    <?php echo esc_html( $cat->name ); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- ডান পাশের অ্যারো -->
        <button type="button" class="top-cat-arrow right-arrow" id="topCatNext" aria-label="Scroll Right">
            <i class="fa-solid fa-chevron-right"></i>
        </button>
    </div>
</div>