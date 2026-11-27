<?php
/**
 * Custom Dashboard Menu for Homepage Category Sections
 *
 * @package BD_Soft
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * ১. ড্যাশবোর্ডের বাম পাশের মেইন মেনুতে "Home Sections" যোগ করা
 */
function bdsoft_add_home_sections_admin_menu() {
    add_menu_page(
        'Homepage Sections',           // পেজ টাইটেল
        'Home Sections',               // ড্যাশবোর্ড মেনুর নাম
        'manage_options',              // অ্যাডমিন পারমিশন
        'bdsoft-home-sections',        // মেনু স্লাগ
        'bdsoft_home_sections_admin_page', // পেজ রেন্ডার ফাংশন
        'dashicons-layout',            // ড্যাশবোর্ড আইকন
        25                             // পজিশন (Comments-এর নিচে)
    );
}
add_action( 'admin_menu', 'bdsoft_add_home_sections_admin_menu' );

/**
 * ২. ড্যাশবোর্ড সেটিংস পেজের HTML ও সেভ লজিক
 */
function bdsoft_home_sections_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    // ফর্ম সাবমিট হলে ডেটা সেভ করা
    if ( isset( $_POST['bdsoft_save_sections'] ) && check_admin_referer( 'bdsoft_home_sections_nonce' ) ) {
        $sections = array();

        if ( ! empty( $_POST['sections'] ) && is_array( $_POST['sections'] ) ) {
            foreach ( $_POST['sections'] as $sec ) {
                $cat_id = isset( $sec['cat_id'] ) ? absint( $sec['cat_id'] ) : 0;
                $title  = isset( $sec['title'] ) ? sanitize_text_field( wp_unslash( $sec['title'] ) ) : '';
                $icon   = isset( $sec['icon'] ) ? sanitize_text_field( wp_unslash( $sec['icon'] ) ) : 'fa-solid fa-folder';
                $count  = isset( $sec['count'] ) ? absint( $sec['count'] ) : 4;

                if ( $cat_id > 0 && ! empty( $title ) ) {
                    $sections[] = array(
                        'cat_id' => $cat_id,
                        'title'  => $title,
                        'icon'   => $icon ?: 'fa-solid fa-folder',
                        'count'  => $count > 0 ? $count : 4,
                    );
                }
            }
        }

        update_option( 'bdsoft_homepage_sections_data', $sections );
        echo '<div class="notice notice-success is-dismissible"><p><strong>Homepage Sections সেভ হয়েছে!</strong></p></div>';
    }

    $saved_sections = get_option( 'bdsoft_homepage_sections_data', array() );
    $all_categories = get_categories( array( 'hide_empty' => false ) );
    ?>

    <div class="wrap">
        <h1><span class="dashicons dashicons-layout" style="font-size:28px; margin-right:8px;"></span>Homepage Category Sections</h1>
        <p>এখান থেকে হোমপেজে কোন কোন ক্যাটাগরি বা সাব-ক্যাটাগরি দেখাবে তা যোগ করুন, এডিট করুন বা সিরিয়াল পরিবর্তন করুন।</p>

        <form method="post" action="">
            <?php wp_nonce_field( 'bdsoft_home_sections_nonce' ); ?>

            <table class="widefat fixed striped" id="bdsoft-sections-table" style="margin-top:15px; max-width:950px;">
                <thead>
                    <tr>
                        <th style="width:25%;">Category / Sub-Category</th>
                        <th style="width:30%;">Section Title</th>
                        <th style="width:25%;">FontAwesome Icon Class</th>
                        <th style="width:10%;">Posts</th>
                        <th style="width:10%;">Action</th>
                    </tr>
                </thead>
                <tbody id="bdsoft-sections-body">
                    <?php
                    if ( ! empty( $saved_sections ) ) :
                        foreach ( $saved_sections as $index => $row ) :
                            bdsoft_render_admin_section_row( $index, $row, $all_categories );
                        endforeach;
                    else :
                        bdsoft_render_admin_section_row( 0, array(), $all_categories );
                    endif;
                    ?>
                </tbody>
            </table>

            <p style="margin-top:15px;">
                <button type="button" class="button button-secondary" id="bdsoft-add-row">+ Add New Section</button>
                <button type="submit" name="bdsoft_save_sections" class="button button-primary" style="margin-left:10px;">Save Changes</button>
            </p>
        </form>
    </div>

    <!-- নতুন রো যোগ করার টেমপ্লেট ও স্ক্রিপ্ট -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const tbody = document.getElementById('bdsoft-sections-body');
        const addBtn = document.getElementById('bdsoft-add-row');

        addBtn.addEventListener('click', function() {
            const index = tbody.querySelectorAll('tr').length;
            const firstRow = tbody.querySelector('tr');
            const newRow = firstRow.cloneNode(true);

            newRow.querySelectorAll('input, select').forEach(function(el) {
                const name = el.getAttribute('name');
                if (name) {
                    el.setAttribute('name', name.replace(/\[\d+\]/, '[' + index + ']'));
                }
                if (el.tagName === 'INPUT') {
                    el.value = el.type === 'number' ? '4' : '';
                } else if (el.tagName === 'SELECT') {
                    el.selectedIndex = 0;
                }
            });

            tbody.appendChild(newRow);
        });

        tbody.addEventListener('click', function(e) {
            if (e.target.classList.contains('bdsoft-remove-row')) {
                const rows = tbody.querySelectorAll('tr');
                if (rows.length > 1) {
                    e.target.closest('tr').remove();
                } else {
                    alert('অন্তত একটি রো থাকতে হবে।');
                }
            }
        });
    });
    </script>
    <?php
}

/**
 * অ্যাডমিন টেবিলের প্রতিটি রো রেন্ডার হেল্পার
 */
function bdsoft_render_admin_section_row( $index, $row, $categories ) {
    $selected_cat = isset( $row['cat_id'] ) ? (int) $row['cat_id'] : 0;
    $title        = isset( $row['title'] ) ? $row['title'] : '';
    $icon         = isset( $row['icon'] ) ? $row['icon'] : '';
    $count        = isset( $row['count'] ) ? (int) $row['count'] : 4;
    ?>
    <tr>
        <td>
            <select name="sections[<?php echo esc_attr( $index ); ?>][cat_id]" style="width:100%;" required>
                <option value="">-- Select Category --</option>
                <?php foreach ( $categories as $cat ) : ?>
                    <option value="<?php echo esc_attr( $cat->term_id ); ?>" <?php selected( $selected_cat, $cat->term_id ); ?>>
                        <?php echo esc_html( $cat->name ); ?> (<?php echo esc_html( $cat->slug ); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </td>
        <td>
            <input type="text" name="sections[<?php echo esc_attr( $index ); ?>][title]" value="<?php echo esc_attr( $title ); ?>" placeholder="e.g. Popular Android Games" style="width:100%;" required />
        </td>
        <td>
            <input type="text" name="sections[<?php echo esc_attr( $index ); ?>][icon]" value="<?php echo esc_attr( $icon ); ?>" placeholder="e.g. fa-solid fa-gamepad" style="width:100%;" />
        </td>
        <td>
            <input type="number" name="sections[<?php echo esc_attr( $index ); ?>][count]" value="<?php echo esc_attr( $count ); ?>" min="1" max="20" style="width:100%;" />
        </td>
        <td>
            <button type="button" class="button bdsoft-remove-row" style="color:#b32d2e;">Remove</button>
        </td>
    </tr>
    <?php
}

/**
 * ৩. ফ্রন্টএন্ডে (front-page.php) সেকশনগুলো দেখানোর ফাংশন
 */
function bdsoft_render_homepage_menu_sections() {
    $sections = get_option( 'bdsoft_homepage_sections_data', array() );

    if ( empty( $sections ) || ! is_array( $sections ) ) {
        return;
    }

    foreach ( $sections as $sec ) {
        $cat_id  = isset( $sec['cat_id'] ) ? (int) $sec['cat_id'] : 0;
        $cat_obj = get_category( $cat_id );

        if ( ! $cat_obj || is_wp_error( $cat_obj ) ) {
            continue;
        }

        $title = ! empty( $sec['title'] ) ? $sec['title'] : $cat_obj->name;
        $icon  = ! empty( $sec['icon'] ) ? $sec['icon'] : 'fa-solid fa-folder';
        $count = ! empty( $sec['count'] ) ? (int) $sec['count'] : 4;

        $plat_query = new WP_Query( array(
            'cat'            => $cat_id,
            'posts_per_page' => $count,
        ) );

        if ( $plat_query->have_posts() ) :
            ?>
            <section class="home-category-block">
                <div class="section-header">
                    <h2 class="section-heading">
                        <i class="<?php echo esc_attr( $icon ); ?> text-blue"></i>
                        <?php echo esc_html( $title ); ?>
                    </h2>
                    <a href="<?php echo esc_url( get_category_link( $cat_id ) ); ?>" class="see-all-btn">
                        See All <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="apps-grid">
                    <?php
                    while ( $plat_query->have_posts() ) :
                        $plat_query->the_post();
                        $app_version = get_post_meta( get_the_ID(), 'app_version', true );
                        $app_size    = get_post_meta( get_the_ID(), 'app_size', true );
                        ?>
                        <div class="app-card">
                            <a href="<?php the_permalink(); ?>" class="app-card-link">
                                <div class="app-icon-wrap">
                                    <?php if ( has_post_thumbnail() ) : ?>
                                        <?php the_post_thumbnail( 'medium', array( 'class' => 'app-icon' ) ); ?>
                                    <?php else : ?>
                                        <div class="app-icon-placeholder"><i class="fa-solid fa-cube"></i></div>
                                    <?php endif; ?>
                                </div>
                                <div class="app-info">
                                    <h3 class="app-name"><?php the_title(); ?></h3>
                                    <div class="app-meta">
                                        <?php if ( $app_version ) : ?><span class="app-version">v<?php echo esc_html( $app_version ); ?></span><?php endif; ?>
                                        <?php if ( $app_size ) : ?><span class="app-size"><?php echo esc_html( $app_size ); ?></span><?php endif; ?>
                                    </div>
                                    <p class="app-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 10, '...' ); ?></p>
                                </div>
                            </a>
                            <div class="app-action">
                                <span class="card-cat-tag"><?php echo esc_html( $cat_obj->name ); ?></span>
                                <a href="<?php the_permalink(); ?>" class="download-btn-sm">Download</a>
                            </div>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
            </section>
            <?php
        endif;
    }
}