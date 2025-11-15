<?php
/**
 * Template for Contact Us page
 * Template Name: Contact Us Page
 */

get_header(); ?>

<main class="main-content page-content contact-page">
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
                        $content = get_the_content();
                        if (empty(trim(strip_tags($content)))) {
                            // Show default OnespaceAI content if no content is added
                            echo onespace_get_default_contact_content();
                        } else {
                            the_content();
                        }
                        ?>
                    </div>
                </article>
            <?php endwhile;
        else :
            // If page doesn't exist, show default content
            ?>
            <article class="page-article">
                <header class="page-header">
                    <h1 class="page-title">Contact Us</h1>
                </header>
                
                <div class="page-content-area">
                    <?php echo onespace_get_default_contact_content(); ?>
                </div>
            </article>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>