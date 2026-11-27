<?php
/**
 * The front page template file
 * 
 * @package BD_Soft
 */

get_header(); 
?>

<main class="homepage-wrapper">

    <!-- ১. হিরো এবং কুইক প্ল্যাটফর্ম ব্যানার -->
    <section class="home-hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Download Safe & Latest Software, Apps & Games</h1>
                <p class="hero-subtitle">Fast, direct, and virus-free downloads for Windows, Android, Mac, iOS, and Linux.</p>
                
                <!-- কুইক প্ল্যাটফর্ম পিলস -->
                <div class="hero-platforms">
                    <a href="<?php echo esc_url( home_url( '/windows' ) ); ?>" class="hero-os-badge win"><i class="fa-brands fa-windows"></i> Windows</a>
                    <a href="<?php echo esc_url( home_url( '/android' ) ); ?>" class="hero-os-badge and"><i class="fa-brands fa-android"></i> Android</a>
                    <a href="<?php echo esc_url( home_url( '/mac' ) ); ?>" class="hero-os-badge mac"><i class="fa-brands fa-apple"></i> Mac</a>
                    <a href="<?php echo esc_url( home_url( '/ios' ) ); ?>" class="hero-os-badge ios"><i class="fa-brands fa-app-store-ios"></i> iOS</a>
                    <a href="<?php echo esc_url( home_url( '/linux' ) ); ?>" class="hero-os-badge lin"><i class="fa-brands fa-linux"></i> Linux</a>
                </div>
            </div>
        </div>
    </section>

    <div class="container home-sections-container">

        <!-- ২. লেটেস্ট আপডেটস (Latest Releases) -->
        <section class="home-category-block">
            <div class="section-header">
                <h2 class="section-heading"><i class="fa-solid fa-bolt text-blue"></i> Latest Releases</h2>
                <a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>" class="see-all-btn">View All <i class="fa-solid fa-arrow-right"></i></a>
            </div>

            <div class="apps-grid">
                <?php
                $latest_query = new WP_Query( array(
                    'post_type'      => 'post',
                    'posts_per_page' => 10,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                ) );

                if ( $latest_query->have_posts() ) :
                    while ( $latest_query->have_posts() ) : $latest_query->the_post();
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
                                <?php
                                $cats = get_the_category();
                                $cat_name = ! empty( $cats ) ? $cats[0]->name : 'Software';
                                ?>
                                <span class="card-cat-tag"><?php echo esc_html( $cat_name ); ?></span>
                                <a href="<?php the_permalink(); ?>" class="download-btn-sm">Download</a>
                            </div>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </section>

        <!-- ৩. প্ল্যাটফর্ম ভিত্তিক ডাইনামিক সেকশন (Windows & Android) -->
        <?php
        if ( function_exists( 'bdsoft_render_homepage_menu_sections' ) ) {
            bdsoft_render_homepage_menu_sections( 4 );
        }
        ?>

    </div>
</main>

<?php get_footer(); ?>