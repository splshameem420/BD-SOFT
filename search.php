<?php
/**
 * The template for displaying search results pages
 * 
 * @package BD_Soft
 */

get_header();

$search_query = get_search_query();
$paged        = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
?>

<div class="search-results-page">
    <div class="container">
        
        <!-- সার্চ হেডার সেকশন -->
        <div class="search-header-box">
            <h1 class="search-title">
                Search Results for: <span class="highlight">"<?php echo esc_html( $search_query ); ?>"</span>
            </h1>
            <p class="search-count">
                <?php 
                global $wp_query;
                echo esc_html( $wp_query->found_posts ) . ' apps and files found'; 
                ?>
            </p>
        </div>

        <?php if ( have_posts() ) : ?>
            
            <!-- অ্যাপস বা পোস্টের গ্রিড লেআউট -->
            <div class="apps-grid">
                <?php while ( have_posts() ) : the_post(); 
                    // যদি আপনার কাস্টম থাম্বনেইল বা মেটা ফিল্ড থাকে (যেমন সাইজ, ভার্সন ইত্যাদি)
                    $app_version = get_post_meta( get_the_ID(), 'app_version', true );
                    $app_size    = get_post_meta( get_the_ID(), 'app_size', true );
                ?>
                    <div class="app-card">
                        <a href="<?php the_permalink(); ?>" class="app-card-link">
                            <div class="app-icon-wrap">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail( 'medium', array( 'class' => 'app-icon' ) ); ?>
                                <?php else : ?>
                                    <div class="app-icon-placeholder">
                                        <i class="fa-solid fa-cube"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="app-info">
                                <h3 class="app-name"><?php the_title(); ?></h3>
                                
                                <div class="app-meta">
                                    <?php if ( ! empty( $app_version ) ) : ?>
                                        <span class="app-version">v<?php echo esc_html( $app_version ); ?></span>
                                    <?php endif; ?>
                                    
                                    <?php if ( ! empty( $app_size ) ) : ?>
                                        <span class="app-size"><?php echo esc_html( $app_size ); ?></span>
                                    <?php endif; ?>
                                </div>

                                <p class="app-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 12, '...' ); ?></p>
                            </div>
                        </a>
                        
                        <div class="app-action">
                            <a href="<?php the_permalink(); ?>" class="download-btn-sm">Download</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- পেজিনেশন (Pagination) -->
            <div class="site-pagination">
                <?php
                echo paginate_links( array(
                    'prev_text' => '<i class="fa-solid fa-chevron-left"></i> Prev',
                    'next_text' => 'Next <i class="fa-solid fa-chevron-right"></i>',
                ) );
                ?>
            </div>

        <?php else : ?>
            
            <!-- যদি কোনো রেজাল্ট না থাকে (Empty State) -->
            <div class="no-search-results">
                <div class="no-results-icon">
                    <i class="fa-solid fa-face-frown"></i>
                </div>
                <h2>No Apps Found</h2>
                <p>We couldn't find anything matching <strong>"<?php echo esc_html( $search_query ); ?>"</strong>. Try checking your spelling or searching for another keyword.</p>
                
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="back-home-btn">Go Back to Home</a>
            </div>

        <?php endif; ?>

    </div>
</div>

<?php 
get_footer();