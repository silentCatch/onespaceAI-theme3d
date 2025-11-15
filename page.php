<?php
/**
 * Generic Page Template
 * This template will be used for all pages that don't have a specific template
 */

get_header(); ?>

<main class="main-content page-content generic-page">
    <div class="page-container">
        <?php
        if (have_posts()) :
            while (have_posts()) : the_post(); ?>
                <article class="page-article">
                    <header class="page-header">
                        <h1 class="page-title"><?php the_title(); ?></h1>
                    </header>
                    
                    <div class="page-content-area">
                        <?php 
                        $page_slug = get_post_field('post_name', get_post());
                        
                        // Check if this is one of our special pages and show default content if empty
                        $content = get_the_content();
                        if (empty(trim(strip_tags($content)))) {
                            if (strpos($page_slug, 'about') !== false) {
                                echo onespace_get_default_about_content();
                            } elseif (strpos($page_slug, 'contact') !== false) {
                                echo onespace_get_default_contact_content();
                            } elseif (strpos($page_slug, 'terms') !== false || strpos($page_slug, 'conditions') !== false) {
                                echo onespace_get_default_terms_content();
                            } else {
                                echo '<div class="default-page-content"><p>This page has no content yet. Please add content through the WordPress admin panel.</p></div>';
                            }
                        } else {
                            the_content();
                        }
                        ?>
                    </div>
                </article>
            <?php endwhile;
        else : ?>
            <article class="page-article">
                <header class="page-header">
                    <h1 class="page-title">Page Not Found</h1>
                </header>
                
                <div class="page-content-area">
                    <p>Sorry, the page you are looking for does not exist.</p>
                </div>
            </article>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>