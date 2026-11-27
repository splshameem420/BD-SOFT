<!-- Search Section -->
<section class="hero-search-section">
    <div class="search-wrapper">
        <form class="main-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <input type="search" name="s" value="<?php echo get_search_query(); ?>" placeholder="Search apps, games, software, bots, other..." required>
            <button type="submit" aria-label="Search">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>
    </div>
</section>

<script>
document.getElementById('cleanSearchForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const query = document.getElementById('cleanSearchInput').value.trim();
    if (query) {
        window.location.href = "<?php echo home_url('/search/'); ?>" + encodeURIComponent(query);
    }
});
</script>