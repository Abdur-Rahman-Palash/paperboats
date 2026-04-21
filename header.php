<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title('|', true, 'right'); ?> <?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="navbar">
    <div class="nav-container">
        <div class="logo">
            <a href="<?php echo home_url('/'); ?>" class="logo-link">
                <?php
                if (has_custom_logo()) {
                    the_custom_logo();
                } else {
                    echo '<div class="logo-text">';
                    echo '<span class="logo-icon">PB</span>';
                    echo '<span class="logo-name">' . get_bloginfo('name') . '</span>';
                    echo '</div>';
                }
                ?>
            </a>
        </div>
        
        <nav class="main-nav">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_class' => 'nav-menu',
                'container' => false,
                'fallback_cb' => 'papaerboat_fallback_menu',
            ));
            ?>
        </nav>
        
        <div class="nav-actions">
            <button class="search-toggle" aria-label="<?php _e('Search', 'papaerboat'); ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
            </button>
            
            <a href="<?php echo home_url('/login'); ?>" class="btn btn-outline btn-sm">
                <?php _e('Sign In', 'papaerboat'); ?>
            </a>
            
            <a href="<?php echo home_url('/signup'); ?>" class="btn btn-primary btn-sm">
                <?php _e('Get Started', 'papaerboat'); ?>
            </a>
        </div>
        
        <button class="mobile-menu-toggle" aria-label="<?php _e('Toggle mobile menu', 'papaerboat'); ?>">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
    
    <!-- Search Overlay -->
    <div class="search-overlay">
        <div class="search-container">
            <button class="search-close" aria-label="<?php _e('Close search', 'papaerboat'); ?>">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
            <form role="search" method="get" class="search-form" action="<?php echo home_url('/'); ?>">
                <label for="search-input" class="screen-reader-text"><?php _e('Search for:', 'papaerboat'); ?></label>
                <input type="search" id="search-input" name="s" placeholder="<?php _e('Search courses, lessons, topics...', 'papaerboat'); ?>" autocomplete="off">
                <button type="submit" class="search-submit">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                </button>
            </form>
            <div class="search-suggestions">
                <h3><?php _e('Popular Searches', 'papaerboat'); ?></h3>
                <div class="suggestion-tags">
                    <a href="<?php echo home_url('/?s=mathematics'); ?>"><?php _e('Mathematics', 'papaerboat'); ?></a>
                    <a href="<?php echo home_url('/?s=science'); ?>"><?php _e('Science', 'papaerboat'); ?></a>
                    <a href="<?php echo home_url('/?s=programming'); ?>"><?php _e('Programming', 'papaerboat'); ?></a>
                    <a href="<?php echo home_url('/?s=art'); ?>"><?php _e('Art & Design', 'papaerboat'); ?></a>
                </div>
            </div>
        </div>
    </div>
</header>

<?php
function papaerboat_fallback_menu() {
    echo '<ul class="nav-menu">';
    echo '<li><a href="' . home_url('/') . '">' . __('Home', 'papaerboat') . '</a></li>';
    echo '<li><a href="' . home_url('/courses') . '">' . __('Courses', 'papaerboat') . '</a></li>';
    echo '<li><a href="' . home_url('/about') . '">' . __('About', 'papaerboat') . '</a></li>';
    echo '<li><a href="' . home_url('/contact') . '">' . __('Contact', 'papaerboat') . '</a></li>';
    echo '</ul>';
}
?>
