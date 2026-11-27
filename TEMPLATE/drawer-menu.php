<!-- Drawer Menu Template -->
<aside class="mobile-drawer" id="drawerMenu">
    <div class="drawer-platform">Platforms
        <ul class="drawer-menu">
            <li><a href="<?php echo esc_url( home_url( '/android' ) ); ?>" class="platform-link"><i class="fa-brands fa-android" style="color: #3ddc84;"></i> Android</a></li>
            <li><a href="<?php echo esc_url( home_url( '/ios' ) ); ?>" class="platform-link"><i class="fa-brands fa-apple" style="color: #555555;"></i> iOS</a></li>
            <li><a href="<?php echo esc_url( home_url( '/mac' ) ); ?>" class="platform-link"><i class="fa-brands fa-apple" style="color: #555555;"></i> Mac</a></li>
            <li><a href="<?php echo esc_url( home_url( '/windows' ) ); ?>" class="platform-link"><i class="fa-brands fa-windows" style="color: #010101;"></i> Windows</a></li>
            <li><a href="<?php echo esc_url( home_url( '/linux' ) ); ?>" class="platform-link"><i class="fa-brands fa-linux" style="color: #555555;"></i> Linux</a></li>
            <li><a href="<?php echo esc_url( home_url( '/web' ) ); ?>" class="platform-link"><i class="fa-solid fa-globe" style="color: #4caf50;"></i> Web</a></li>
            <li><a href="<?php echo esc_url( home_url( '/bot' ) ); ?>" class="platform-link"><i class="fa-solid fa-robot" style="color: #9e9e9e;"></i> Bot</a></li>
        </ul>
    </div>

    <div class="drawer-categories">Categories
        <?php
        if ( has_nav_menu( 'drawer-menu' ) ) {
            wp_nav_menu( array(
                'theme_location' => 'drawer-menu',
                'menu_class'     => 'drawer-menu',
                'container'      => false,
            ) );
        } else {
            echo '<ul class="drawer-menu">';
            $categories = get_categories( array( 'number' => 6, 'orderby' => 'count', 'order' => 'DESC' ) );
            foreach ( $categories as $category ) {
                echo '<li><a href="' . esc_url( get_category_link( $category->term_id ) ) . '"><i class="fa-solid fa-folder"></i> ' . esc_html( $category->name ) . '</a></li>';
            }
            echo '</ul>';
        }
        ?>
    </div>
</aside>