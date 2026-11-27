<?php
/**
 * Template Part: Sub Header / Filter Bar (TEMPLATE/sub-head.php)
 */

$current_path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

// ম্যানুয়াল লিস্ট: যেসব ইউআরএল-এ সাব-হেডারটি শো করবে না (None থাকবে)
$hide_on_urls = array(
    '',
    'post',
    'page',
    'about',
    'contact',
    'terms-of-service',
    'privacy-policy',
);

// যদি বর্তমান ইউআরএল পাথ উপরের লিস্টের ভেতরে থাকে, তবে সাব-হেডার লোড হবে না
if (is_front_page() || is_home() || is_single() || is_page() || is_search() || in_array($current_path, $hide_on_urls, true)) {
    return;
}

// header.php থেকে পাঠানো active_os রিসিভ করা (যেমন: windows, android, mac)
$active_os = isset($args['active_os']) ? $args['active_os'] : '';
$current_cat = get_queried_object();

$parent_id = 0;
$ancestors = array();

// ১. যদি এটি আসল কোনো ক্যাটাগরি পেজ হয়
if (is_category() && $current_cat && isset($current_cat->term_id)) {
    $ancestors = get_ancestors($current_cat->term_id, 'category');
    $parent_id = !empty($ancestors) ? end($ancestors) : $current_cat->term_id;
}
// ২. যদি হোমপেজ বা /windows হয়, তবে header.php এর $active_os স্লাগ দিয়ে ক্যাটাগরি খুঁজে বের করা
elseif (!empty($active_os)) {
    $parent_term = get_term_by('slug', $active_os, 'category');
    if ($parent_term && !is_wp_error($parent_term)) {
        $parent_id = $parent_term->term_id;
    }
}

// যদি প্যারেন্ট ক্যাটাগরি (যেমন: Windows) ডাটাবেজে পাওয়া যায়
if ($parent_id > 0) {
    $parent_obj = get_term($parent_id, 'category');

    if ($parent_obj && !is_wp_error($parent_obj)) {
        $parent_link = get_category_link($parent_id);

        // এই প্যারেন্টের আন্ডারে সাব-ক্যাটাগরিগুলো (যেমন: Software, Games) ফেচ করা
        $sub_categories = get_categories(array(
            'parent' => $parent_id,
            'hide_empty' => false,
            'orderby' => 'name',
            'order' => 'ASC',
        ));

        // **নতুন লজিক:** যদি এই প্যারেন্টের আন্ডারে কোনো সাব-ক্যাটাগরি না থাকে, তবে সাব-হেডার দেখাবে না (return করে দিবে)
        if (empty($sub_categories) || is_wp_error($sub_categories)) {
            return;
        }

        // চেক করা বর্তমানে কোন বাটনটি active থাকবে ('All' নাকি কোনো সাব-ক্যাটাগরি)
        $is_all_active = true;
        if (is_category() && isset($current_cat->term_id) && $current_cat->term_id !== $parent_id) {
            $is_all_active = false;
        }
        ?>

        <div class="platform-sub-header">
            <div class="container">
                <ul class="sub-filter-nav">
                    <!-- ১. 'All' বাটন -->
                    <li>
                        <a href="<?php echo esc_url($parent_link); ?>"
                            class="filter-link <?php echo $is_all_active ? 'active' : ''; ?>">
                            All
                        </a>
                    </li>

                    <?php
                    // ২. ডাইনামিক সাব-ক্যাটাগরি লুপ
                    foreach ($sub_categories as $sub_cat) {
                        $sub_link = get_category_link($sub_cat->term_id);
                        $is_active = (is_category() && isset($current_cat->term_id) && ($current_cat->term_id == $sub_cat->term_id || in_array($sub_cat->term_id, $ancestors))) ? 'active' : '';

                        echo '<li>';
                        echo '<a href="' . esc_url($sub_link) . '" class="filter-link ' . $is_active . '">';
                        echo esc_html($sub_cat->name);
                        echo '</a>';
                        echo '</li>';
                    }
                    ?>
                </ul>
            </div>
        </div>

        <?php
    }
}