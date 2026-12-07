<?php

/**
 * Template Name: About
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

                <span class="pbkf-crumb-current"><?php the_title(); ?></span>

            </div>

            <div class="pbkf-hero-title-wrap">

                <h1 class="pbkf-hero-title"><?php the_title(); ?></h1>

            </div>

        </div>

    </div>



    <div class="pbkf-hero-curve">

        <svg viewBox="0 0 1440 110" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">

            <path d="M0,64 C240,120 480,10 720,40 C960,70 1200,120 1440,50 L1440,110 L0,110 Z" fill="#FFFFFF"></path>

        </svg>

    </div>

</section>

<div class="pbkf-about-page">

    <!-- ==========================================================

       2. OUR STORY

       ========================================================== -->

    <section class="pbkf-story-section">

        <div class="pbkf-section-container">

            <div class="pbkf-story-grid">
                <div class="pbkf-story-media-col">

                    <div class="pbkf-story-decor-blob"></div>

                    <div class="pbkf-story-experience-badge">

                        <?php the_field('image_small_content'); ?>

                    </div>

                    <div class="pbkf-story-image-primary">

                        <img src="<?php the_field('image_one'); ?>"

                            alt="<?php the_field('image_one_name'); ?>">

                    </div>

                    <div class="pbkf-story-image-floating">

                        <img src="<?php the_field('image_two'); ?>"

                            alt="<?php the_field('image_two_name'); ?>">

                    </div>

                </div>

                <div class="pbkf-story-content-col">
                    <div class="content">
                        <span class="eyebrow"><?php the_title(); ?></span>
                        <?php the_field('small_content'); ?>
                    </div>

                    <?php the_content(); ?>

                </div>

            </div>

        </div>

    </section>

    <!-- ==========================================================

       3. VISION & MISSION

       ========================================================== -->

    <section class="pbkf-vision-mission-section">

        <div class="pbkf-section-container">
            <div class="content">
                <span class="eyebrow"><?php the_field('our_vission_title'); ?></span>
                <?php the_field('our_vission_subtitle'); ?>
            </div>

            <div class="pbkf-vm-grid">

                <?php
                    if (have_rows('our_vission_content')):
                        // Loop through rows.
            
                        while (have_rows('our_vission_content')) : the_row();
                ?>

                <div class="pbkf-vm-card">

                    <div class="pbkf-vm-icon-circle">

                        <svg viewBox="0 0 24 24" fill="none">

                            <path class="pbkf-icon-stroke"

                                d="M12 21C12 21 4 15.5 4 9.5C4 6.5 6.5 4 9.5 4C10.9 4 12 4.7 12 4.7C12 4.7 13.1 4 14.5 4C17.5 4 20 6.5 20 9.5C20 15.5 12 21 12 21Z"

                                stroke="#1E63C6" stroke-width="1.8" stroke-linejoin="round" />

                        </svg>

                    </div>

                    <h3 class="pbkf-vm-card-heading"><?php echo get_sub_field('title'); ?></h3>

                    <div class="pbkf-vm-card-desc-wrap">

                        <div class="pbkf-body-text"><?php echo get_sub_field('content'); ?></div>

                    </div>

                </div>

                <?php
                    endwhile;
        
                // No value.
                else :
                // Do something...
                endif;
                ?>

            </div>

        </div>

    </section>

    <!-- ==========================================================

       4. OUR JOURNEY — TIMELINE

       ========================================================== -->

    <section class="pbkf-journey-section">

        <div class="pbkf-journey-bg-decor"></div>

        <div class="pbkf-section-container">
            <div class="content">
                <span class="eyebrow"><?php the_field('milestone_title'); ?></span>
                <?php the_field('milestone_subtitle'); ?>
            </div>


            <?php if ( have_rows( 'timeline_items' ) ) : ?>
                <div class="pbkf-timeline-wrap">
                    <?php 
                    $counter = 0;
                    while ( have_rows( 'timeline_items' ) ) : the_row(); 
                        // Get sub-field values
                        $year  = get_sub_field( 'timeline_year' );
                        $title = get_sub_field( 'timeline_title' );
                        $desc  = get_sub_field( 'timeline_desc' );
                        
                        // Determine odd/even rows for the alternating layout/spacer
                        $is_even = ( $counter % 2 === 0 );
                    ?>
                        <article class="pbkf-timeline-item">
                            <?php if ( $is_even ) : ?>
                                <div class="pbkf-timeline-card">
                                    <div class="pbkf-timeline-year"><?php echo esc_html( $year ); ?></div>
                                    <h3 class="pbkf-timeline-title"><?php echo esc_html( $title ); ?></h3>
                                    <div class="pbkf-timeline-desc"><?php echo esc_html( $desc ); ?></div>
                                </div>
                                <div class="pbkf-timeline-node">
                                    <?php pbkf_render_timeline_svg( $year ); // Helper function for SVGs ?>
                                </div>
                                <div class="pbkf-timeline-spacer"></div>
                            <?php else : ?>
                                <div class="pbkf-timeline-spacer"></div>
                                <div class="pbkf-timeline-node">
                                    <?php pbkf_render_timeline_svg( $year ); // Helper function for SVGs ?>
                                </div>
                                <div class="pbkf-timeline-card">
                                    <div class="pbkf-timeline-year"><?php echo esc_html( $year ); ?></div>
                                    <h3 class="pbkf-timeline-title"><?php echo esc_html( $title ); ?></h3>
                                    <div class="pbkf-timeline-desc"><?php echo esc_html( $desc ); ?></div>
                                </div>
                            <?php endif; ?>
                        </article>
                    <?php 
                        $counter++;
                    endwhile; 
                    ?>
                </div>
            <?php endif; ?>

        </div>

    </section>

    <!-- ==========================================================

       8. LEADERSHIP TEAM

       ========================================================== -->

    <section class="pbkf-team-section">

        <div class="pbkf-section-container">

            <div class="content">
                <span class="eyebrow"><?php the_field('team_title'); ?></span>
                <?php the_field('team_subtitle'); ?>
            </div>



            <div class="pbkf-team-grid">

                <?php 
                    $args = array(
                        'post_type' => 'teams',
                        'posts_per_page' => -1,
                    );
                    $team_query = new WP_Query($args);
                    $count = 0; // Needed for the 'active' class and indicators

                    if ($team_query->have_posts()) : while ($team_query->have_posts()) : $team_query->the_post(); $post_id = get_the_ID();
                ?>

                <div class="pbkf-team-card">

                    <div class="pbkf-team-img-wrap">
                        <?php $bg_url = get_the_post_thumbnail_url($post_id, 'full'); ?>
                        <img src="<?php echo esc_url($bg_url); ?>"

                            alt="Portrait of <?php the_title(); ?>">

                    </div>

                    <div class="pbkf-team-info">

                        <div class="pbkf-team-name"><?php the_title(); ?></div>

                        <div class="pbkf-team-role"><?php the_field('designation', $post_id); ?></div>

                        <div class="pbkf-team-bio"><?php the_content(); ?></div>

                        <div class="pbkf-team-social-row">

                            <div class="pbkf-team-social-icon"><svg viewBox="0 0 24 24">

                                    <path class="pbkf-icon-fill" fill="#123F7A"

                                        d="M22 12a10 10 0 1 0-11.5 9.9v-7H8v-2.9h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.8-1.6 1.6v1.9H16l-.4 2.9h-2.1v7A10 10 0 0 0 22 12Z" />

                                </svg></div>

                            <div class="pbkf-team-social-icon"><svg viewBox="0 0 24 24">

                                    <path class="pbkf-icon-fill" fill="#123F7A"

                                        d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9h4v12H3zM9 9h3.8v1.7h.05c.53-1 1.83-2.05 3.77-2.05 4.03 0 4.78 2.65 4.78 6.1V21h-4v-5.4c0-1.3-.02-2.96-1.8-2.96-1.82 0-2.1 1.42-2.1 2.87V21H9z" />

                                </svg></div>

                        </div>

                    </div>

                </div>

                <?php $count++; endwhile; wp_reset_postdata(); endif; ?>

            </div>

        </div>

    </section>
</div>

<?php get_footer(); ?>