<?php

/**
 * Template Name: Gallery
 * Template Post Type: post, page
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_One
 * @since Twenty Twenty-One 1.0
 */

get_header();
?>

<section class="pbkf-contact-hero">

    <div class="pbkf-hero-decor">

        <svg class="pbkf-decor-1" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.5">

            <path

                d="M12 21s-7-4.4-9.5-9C.6 8.1 3 4 7 4c2 0 3.6 1.1 5 3 1.4-1.9 3-3 5-3 4 0 6.4 4.1 4.5 8-2.5 4.6-9.5 9-9.5 9z">

            </path>

        </svg>

        <svg class="pbkf-decor-2" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.5">

            <circle cx="12" cy="12" r="9"></circle>

            <path d="M12 7v5l3 3"></path>

        </svg>

        <svg class="pbkf-decor-3" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.5">

            <path

                d="M12 21s-7-4.4-9.5-9C.6 8.1 3 4 7 4c2 0 3.6 1.1 5 3 1.4-1.9 3-3 5-3 4 0 6.4 4.1 4.5 8-2.5 4.6-9.5 9-9.5 9z">

            </path>

        </svg>

        <svg class="pbkf-decor-4" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.5">

            <path d="M4 13c0-4.4 3.6-8 8-8s8 3.6 8 8-8 8-8 8-8-3.6-8-8z"></path>

        </svg>

    </div>



    <div class="pbkf-inner-container">

        <div class="pbkf-hero-content">

            <div class="pbkf-breadcrumb">

                <span>Home</span>

                <span>/</span>

                <span class="pbkf-crumb-current">Gallery</span>

            </div>

            <div class="pbkf-hero-title-wrap">

                <h1 class="pbkf-hero-title">Gallery</h1>

            </div>

        </div>

    </div>



    <div class="pbkf-hero-curve">

        <svg viewBox="0 0 1440 110" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">

            <path d="M0,64 C240,120 480,10 720,40 C960,70 1200,120 1440,50 L1440,110 L0,110 Z" fill="#FFFFFF"></path>

        </svg>

    </div>

</section>

<!-- ============================ GALLERY SECTION — copy this block into your page ============================ -->
<section class="gallery-section" id="gallery">
    <div class="gallery-inner container">

        <div class="gallery-filters" role="tablist" aria-label="Filter gallery by category">
            <!-- Added Back: All Moments Filter Button -->
            <button class="gallery-filter-btn active" data-filter="all">All Moments</button>

            <?php
            $categories = get_terms( array(
                'taxonomy'   => 'gallery_category',
                'hide_empty' => true,
            ) );

            if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
                foreach ( $categories as $category ) {
                    echo '<button class="gallery-filter-btn" data-filter="' . esc_attr( $category->slug ) . '">' . esc_html( $category->name ) . '</button>';
                }
            }
            ?>
        </div>

        <div class="gallery-grid" id="galleryGrid">

            <?php
            $args = array(
                'post_type'      => 'galleries',
                'posts_per_page' => -1, // Shows all posts
                'orderby'        => 'date',
                'order'          => 'DESC',
            );

            $gallery_query = new WP_Query( $args );

            if ( $gallery_query->have_posts() ) :
                while ( $gallery_query->have_posts() ) : $gallery_query->the_post();
                    
                    // Get assigned categories for data-category filtering
                    $terms = get_the_terms( get_the_ID(), 'gallery_category' );
                    $category_slugs = '';
                    $category_name = '';

                    if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                        $slug_arr = wp_list_pluck( $terms, 'slug' );
                        $category_slugs = implode( ' ', $slug_arr );
                        $category_name = $terms[0]->name; // Grab first term name for the tag label
                    }

                    $item_class = 'gallery-item'; 
                    
                    // Get Featured Image URLs (full for fancybox, medium/large for grid img)
                    $full_image_url = get_the_post_thumbnail_url( get_the_ID(), 'full' );
                    $thumb_image_url = get_the_post_thumbnail_url( get_the_ID(), 'large' );

                    if ( $full_image_url ) :
            ?>

            <a href="<?php echo esc_url( $full_image_url ); ?>" data-fancybox="gallery" data-caption="<?php echo esc_attr( get_the_excerpt() ); ?>" class="<?php echo esc_attr( $item_class ); ?> <?php the_field('gallery_item_class'); ?>" data-category="<?php echo esc_attr( $category_slugs ); ?>">
                <img src="<?php echo esc_url( $thumb_image_url ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
                <div class="gallery-zoom"><svg viewBox="0 0 24 24" fill="none" stroke="#0e2a5e" stroke-width="2">
                        <circle cx="11" cy="11" r="7" />
                        <path d="M21 21l-4.3-4.3" />
                    </svg></div>
                <div class="gallery-overlay">
                    <?php if ( $category_name ) : ?>
                        <span class="gallery-tag"><?php echo esc_html( $category_name ); ?></span>
                    <?php endif; ?>
                    <span class="gallery-caption"><?php the_title(); ?></span>
                </div>
            </a>
            
            <?php
                    endif;
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p>No gallery items found.</p>';
            endif;
            ?>

        </div>

    </div>
</section>

<?php get_footer(); ?>