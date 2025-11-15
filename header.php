<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php wp_head(); ?>
    
    <!-- Apply saved theme preference immediately to prevent flash -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('onespace-theme-preference');
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark-mode');
            }
        })();
        
        // Add to body immediately when DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', applyThemeToBody);
        } else {
            applyThemeToBody();
        }
        
        function applyThemeToBody() {
            const savedTheme = localStorage.getItem('onespace-theme-preference');
            if (savedTheme === 'dark') {
                document.body.classList.add('dark-mode');
            }
        }
    </script>
    <style>
        /* Apply dark mode immediately to html element */
        html.dark-mode {
            background: #111 !important;
            color: #f1f1f1 !important;
        }
    </style>
</head>
<body <?php body_class(); ?>>

<header class="navbar">

     <!-- LEFT → LOGO -->
    <div class="nav-logo">
        <a href="<?php echo home_url(); ?>">
            <?php if (get_theme_mod('logo_show', true)): 
                $custom_logo = get_theme_mod('custom_logo_image');
                $logo_src = !empty($custom_logo) ? esc_url($custom_logo) : get_template_directory_uri() . '/assets/images/logo.png';
            ?>
                <img src="<?php echo $logo_src; ?>" alt="<?php bloginfo('name'); ?>">
            <?php endif; ?>
            <?php if (get_theme_mod('show_site_title', false)): 
                $brand_name = get_theme_mod('custom_brand_name', '');
                $display_name = !empty($brand_name) ? esc_html($brand_name) : get_bloginfo('name');
            ?>
                <span class="site-title"><?php echo $display_name; ?></span>
            <?php endif; ?>
        </a>
        <?php if (get_theme_mod('show_tagline', false)): 
            $custom_tagline = get_theme_mod('custom_tagline', '');
            $display_tagline = !empty($custom_tagline) ? esc_html($custom_tagline) : get_bloginfo('description');
        ?>
            <span class="site-tagline"><?php echo $display_tagline; ?></span>
        <?php endif; ?>
    </div>

    <!-- CENTER MENU (desktop) -->
    <nav id="primaryNav" class="nav-menu">
        <?php
            $menu_items = wp_nav_menu([
                'theme_location' => 'primary',
                'container' => false,
                'menu_class' => 'menu-items',
                'echo' => false,
                'fallback_cb' => false
            ]);
            
            if ($menu_items) {
                echo $menu_items;
            } else {
                // Check if custom pages exist
                $pages_exist = onespace_all_custom_pages_exist();
                
                if ($pages_exist) {
                    // Show full menu if pages exist
                    ?>
                    <ul class="menu-items fallback-menu">
                        <li><a href="<?php echo home_url(); ?>">Home</a></li>
                        <li><a href="<?php echo onespace_get_page_url('about-us'); ?>">About Us</a></li>
                        <li><a href="<?php echo onespace_get_page_url('contact-us'); ?>">Contact Us</a></li>
                        <li><a href="<?php echo onespace_get_page_url('terms-conditions'); ?>">Terms & Conditions</a></li>
                    </ul>
                    <?php
                } else {
                    // Show default message if pages don't exist
                    ?>
                    <ul class="menu-items fallback-menu">
                        <li><a href="<?php echo home_url(); ?>">Home</a></li>
                        <li class="menu-item-notice" style="padding: 8px 15px; color: #999; font-size: 0.9rem;">
                            [Create About Us, Contact Us, and Terms & Conditions pages in WordPress to display navigation]
                        </li>
                    </ul>
                    <?php
                }
            }
        ?>
    </nav>
 
    <!-- RIGHT → SEARCH + THEME TOGGLE + HAMBURGER -->
    <div class="nav-right">

        <div class="search-area">
            <img id="searchIcon"
                 src="<?php echo get_template_directory_uri(); ?>/assets/images/search.png"
                 alt="search"
                 role="button"
                 aria-controls="searchWrap"
                 aria-expanded="false"
                 tabindex="0">
            <div id="searchWrap" class="search-wrap" aria-hidden="true">
                <form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url('/') ); ?>">
                    <input type="search" id="searchInput" class="search-field" placeholder="Search…" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" />
                    <button type="submit" class="search-submit" aria-label="Search"></button>
                </form>
            </div>
        </div>

        <img id="themeToggle" 
             src="<?php echo get_template_directory_uri(); ?>/assets/images/light-bulb.png" 
             alt="theme">

        <div id="hamburger" class="hamburger" aria-controls="primaryNav" aria-expanded="false" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </div>

    </div>

</header>
