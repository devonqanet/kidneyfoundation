<?php

/**
 * Template Name: Activities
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

<div class="pbkf-activities-page">

    <!-- ==========================================================================

       INTRODUCTION SECTION

       ========================================================================== -->

    <section class="pbkf-intro-section">

        <div class="pbkf-container">

            <div class="pbkf-intro-grid">



                <div class="pbkf-intro-media">

                    <div class="pbkf-intro-media-badge">

                        <?php the_field('image_small_content'); ?>

                    </div>

                    <div class="pbkf-intro-media-main">

                        <img src="<?php the_field('image_one'); ?>"

                            alt="<?php the_field('image_one_name'); ?>">

                    </div>

                    <div class="pbkf-intro-media-float">

                        <img src="<?php the_field('image_two'); ?>"

                            alt="<?php the_field('image_two_name'); ?>">

                    </div>

                </div>



                <div class="pbkf-intro-content">

                    <div class="content">
                        <span class="eyebrow"><?php the_field('what_we_do_title'); ?></span>
                        <?php the_field('what_we_do_subtitle'); ?>
                    </div>

                    <?php the_content(); ?>

                    <div class="pbkf-intro-quote">

                        <div class="pbkf-intro-quote-icon">

                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none">

                                <path

                                    d="M7 8c-2.2 0-4 1.8-4 4v4h4v-4H5c0-1.1.9-2 2-2V8Zm10 0c-2.2 0-4 1.8-4 4v4h4v-4h-2c0-1.1.9-2 2-2V8Z"

                                    fill="#56B34D" />

                            </svg>

                        </div>

                        <div class="pbkf-heading-font pbkf-intro-quote-text">

                            <?php the_field('what_we_do_quote'); ?>

                        </div>

                    </div>

                </div>



            </div>

        </div>

    </section>



    <!-- ==========================================================================

       ACTIVITIES CARD GRID SECTION

       ========================================================================== -->

    <section class="pbkf-activities-grid-section" id="pbkf-activities-grid">

        <div class="pbkf-container">



            <div class="pbkf-section-heading-wrap">
                <div class="content">
                    <span class="eyebrow"><?php the_field('programme_title'); ?></span>
                    <?php the_field('programme_subtitle'); ?>
                </div>
                <div class="pbkf-section-desc">

                    <?php the_field('programme_description'); ?>

                </div>

            </div>

            <div class="pbkf-activities-cards-grid">

                <?php 
                    $args = array(
                        'post_type' => 'services',
                        'posts_per_page' => -1,
                    );
                    $service_query = new WP_Query($args);
                    $count = 0; // Needed for the 'active' class and indicators
                
                    if ($service_query->have_posts()) : while ($service_query->have_posts()) : $service_query->the_post(); $post_id = get_the_ID();
                ?>

                <div class="pbkf-activity-card">

                    <div class="pbkf-activity-icon-circle">

                        <?php 
                            $svg_icon = get_field('icon', $post_id); 
                            if ($svg_icon) {
                                // If your ACF field is set to return an Image URL or an HTML/Text block
                                echo $svg_icon; 
                            }
                        ?>

                    </div>

                    <div class="pbkf-heading-font pbkf-activity-title"><?php the_title(); ?></div>

                    <div class="pbkf-activity-desc"><?php the_content(); ?></div>

                    <a href="#" class="pbkf-activity-link">Learn More

                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">

                            <path d="M7 17 17 7M9 7h8v8" stroke="#1E63C6" stroke-width="2" stroke-linecap="round"

                                stroke-linejoin="round" />

                        </svg>

                    </a>

                </div>

                <?php $count++; endwhile; wp_reset_postdata(); endif; ?>

                <!-- <div class="pbkf-activity-card">

                    <div class="pbkf-activity-icon-circle">

                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none">

                            <path d="M4 21 12 6l8 15H4Z" stroke="#fff" stroke-width="1.8" stroke-linejoin="round" />

                            <path d="M12 6v15" stroke="#fff" stroke-width="1.8" />

                        </svg>

                    </div>

                    <div class="pbkf-heading-font pbkf-activity-title">Free Kidney Health Camps</div>

                    <div class="pbkf-activity-desc">Organize regular kidney screening camps for early diagnosis and

                        community awareness.</div>

                    <a href="#" class="pbkf-activity-link">Learn More

                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">

                            <path d="M7 17 17 7M9 7h8v8" stroke="#1E63C6" stroke-width="2" stroke-linecap="round"

                                stroke-linejoin="round" />

                        </svg>

                    </a>

                </div>



                <div class="pbkf-activity-card">

                    <div class="pbkf-activity-icon-circle">

                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none">

                            <path d="M11 5 6 9H3v6h3l5 4V5Z" stroke="#fff" stroke-width="1.8" stroke-linejoin="round" />

                            <path d="M16 8.5a5 5 0 0 1 0 7M19 6a9 9 0 0 1 0 12" stroke="#fff" stroke-width="1.8"

                                stroke-linecap="round" />

                        </svg>

                    </div>

                    <div class="pbkf-heading-font pbkf-activity-title">Awareness &amp; Education Programs</div>

                    <div class="pbkf-activity-desc">Conduct seminars, workshops, school campaigns, and community

                        awareness drives.</div>

                    <a href="#" class="pbkf-activity-link">Learn More

                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">

                            <path d="M7 17 17 7M9 7h8v8" stroke="#1E63C6" stroke-width="2" stroke-linecap="round"

                                stroke-linejoin="round" />

                        </svg>

                    </a>

                </div>



                <div class="pbkf-activity-card">

                    <div class="pbkf-activity-icon-circle">

                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none">

                            <path d="M12 8v8M8 12h8" stroke="#fff" stroke-width="2" stroke-linecap="round" />

                            <circle cx="12" cy="12" r="9" stroke="#fff" stroke-width="1.8" />

                        </svg>

                    </div>

                    <div class="pbkf-heading-font pbkf-activity-title">Emergency Medical Assistance</div>

                    <div class="pbkf-activity-desc">Provide emergency financial and healthcare assistance for critical

                        kidney patients.</div>

                    <a href="#" class="pbkf-activity-link">Learn More

                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">

                            <path d="M7 17 17 7M9 7h8v8" stroke="#1E63C6" stroke-width="2" stroke-linecap="round"

                                stroke-linejoin="round" />

                        </svg>

                    </a>

                </div>



                <div class="pbkf-activity-card">

                    <div class="pbkf-activity-icon-circle">

                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none">

                            <path

                                d="M12 21s-7.5-4.7-10-9.6C.4 7.8 2.4 4 6.2 4c2 0 3.5 1 4.8 2.7C12.3 5 13.8 4 15.8 4c3.8 0 5.8 3.8 4.2 7.4C19.5 16.3 12 21 12 21Z"

                                stroke="#fff" stroke-width="1.8" stroke-linejoin="round" />

                            <path d="M9 12h6" stroke="#fff" stroke-width="1.8" stroke-linecap="round" />

                        </svg>

                    </div>

                    <div class="pbkf-heading-font pbkf-activity-title">Organ Donation Awareness</div>

                    <div class="pbkf-activity-desc">Promote organ donation through educational campaigns and awareness

                        initiatives.</div>

                    <a href="#" class="pbkf-activity-link">Learn More

                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">

                            <path d="M7 17 17 7M9 7h8v8" stroke="#1E63C6" stroke-width="2" stroke-linecap="round"

                                stroke-linejoin="round" />

                        </svg>

                    </a>

                </div>



                <div class="pbkf-activity-card">

                    <div class="pbkf-activity-icon-circle">

                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none">

                            <path d="M4 20V6a2 2 0 0 1 2-2h9l5 5v11a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2Z" stroke="#fff"

                                stroke-width="1.8" stroke-linejoin="round" />

                            <path d="M9 12h6M9 16h4" stroke="#fff" stroke-width="1.8" stroke-linecap="round" />

                        </svg>

                    </div>

                    <div class="pbkf-heading-font pbkf-activity-title">Patient Counseling</div>

                    <div class="pbkf-activity-desc">Support patients and families through healthcare guidance and

                        emotional counseling.</div>

                    <a href="#" class="pbkf-activity-link">Learn More

                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">

                            <path d="M7 17 17 7M9 7h8v8" stroke="#1E63C6" stroke-width="2" stroke-linecap="round"

                                stroke-linejoin="round" />

                        </svg>

                    </a>

                </div>



                <div class="pbkf-activity-card">

                    <div class="pbkf-activity-icon-circle">

                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none">

                            <circle cx="9" cy="8" r="3" stroke="#fff" stroke-width="1.8" />

                            <circle cx="17" cy="9" r="2.4" stroke="#fff" stroke-width="1.8" />

                            <path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6M14.5 14.5c2.6.2 4.5 2.3 4.5 5.5" stroke="#fff"

                                stroke-width="1.8" stroke-linecap="round" />

                        </svg>

                    </div>

                    <div class="pbkf-heading-font pbkf-activity-title">Volunteer &amp; Community Support</div>

                    <div class="pbkf-activity-desc">Build a network of volunteers who actively participate in foundation

                        programs and services.</div>

                    <a href="#" class="pbkf-activity-link">Learn More

                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">

                            <path d="M7 17 17 7M9 7h8v8" stroke="#1E63C6" stroke-width="2" stroke-linecap="round"

                                stroke-linejoin="round" />

                        </svg>

                    </a>

                </div>



                <div class="pbkf-activity-card">

                    <div class="pbkf-activity-icon-circle">

                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none">

                            <path

                                d="M20 7h-2.2A3 3 0 0 0 12 4a3 3 0 0 0-5.8 3H4a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V8a1 1 0 0 0-1-1Z"

                                stroke="#fff" stroke-width="1.8" stroke-linejoin="round" />

                            <path d="M12 12v9M4 12v6a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-6" stroke="#fff" stroke-width="1.8"

                                stroke-linecap="round" />

                        </svg>

                    </div>

                    <div class="pbkf-heading-font pbkf-activity-title">Fundraising &amp; Charity Events</div>

                    <div class="pbkf-activity-desc">Organize charity events, fundraising campaigns, donation drives, and

                        awareness walks.</div>

                    <a href="#" class="pbkf-activity-link">Learn More

                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">

                            <path d="M7 17 17 7M9 7h8v8" stroke="#1E63C6" stroke-width="2" stroke-linecap="round"

                                stroke-linejoin="round" />

                        </svg>

                    </a>

                </div>



                <div class="pbkf-activity-card">

                    <div class="pbkf-activity-icon-circle">

                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none">

                            <path

                                d="M12 21c-4.8-2.7-8-6.3-8-10.5C4 6.9 6.6 4 10 4c.8 0 1.5.3 2 .8.5-.5 1.2-.8 2-.8 3.4 0 6 2.9 6 6.5C20 14.7 16.8 18.3 12 21Z"

                                stroke="#fff" stroke-width="1.8" stroke-linejoin="round" />

                        </svg>

                    </div>

                    <div class="pbkf-heading-font pbkf-activity-title">Nutrition &amp; Lifestyle Guidance</div>

                    <div class="pbkf-activity-desc">Provide kidney-friendly nutrition guidance and healthy lifestyle

                        education for patients.</div>

                    <a href="#" class="pbkf-activity-link">Learn More

                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none">

                            <path d="M7 17 17 7M9 7h8v8" stroke="#1E63C6" stroke-width="2" stroke-linecap="round"

                                stroke-linejoin="round" />

                        </svg>

                    </a>

                </div> -->



            </div>

        </div>

    </section>



    <!-- ==========================================================================

       IMPACT STATISTICS SECTION

       ========================================================================== -->

    <section class="pbkf-impact-section">

        <div class="pbkf-container">

            <div class="pbkf-section-heading-wrap pbkf-impact-heading-wrap">
                <div class="content">
                    <span class="eyebrow"><?php the_field('impact_title'); ?></span>
                    <?php the_field('impact_subtitle'); ?>
                </div>

                <div class="pbkf-section-desc">

                    <?php the_field('impact_description'); ?>

                </div>

            </div>



            <div class="pbkf-impact-stats-grid">

                <?php
                    if (have_rows('impact_content')):
                        // Loop through rows.
            
                        while (have_rows('impact_content')) : the_row();
                ?>

                <div class="pbkf-impact-stat-card">

                    <div class="pbkf-impact-stat-icon">

                        <?php echo get_sub_field('icon'); ?>

                    </div>

                    <div class="pbkf-heading-font pbkf-impact-stat-number"><?php echo get_sub_field('count'); ?></div>

                    <div class="pbkf-impact-stat-label"><?php echo get_sub_field('title'); ?></div>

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



    <!-- ==========================================================================

       WORKING PROCESS SECTION

       ========================================================================== -->

    <section class="pbkf-process-section">

        <div class="pbkf-container">



            <div class="pbkf-section-heading-wrap">
                <div class="content">
                    <span class="eyebrow"><?php the_field('how_we_help_title'); ?></span>
                    <?php the_field('how_we_help_subtitle'); ?>
                </div>

                <div class="pbkf-section-desc">

                   <?php the_field('how_we_help_description'); ?>

                </div>

            </div>



            <div class="pbkf-process-steps-row">

                <div class="pbkf-process-connector-line"></div>

                <?php
                    if (have_rows('how_we_help_content')):
                        // Loop through rows.
            
                        while (have_rows('how_we_help_content')) : the_row();
                ?>

                <div class="pbkf-process-step-card">

                    <div class="pbkf-process-step-number">

                         <?php echo get_sub_field('icon'); ?>

                    </div>

                    <div class="pbkf-process-step-tag"> <?php echo get_sub_field('steps'); ?></div>

                    <div class="pbkf-heading-font pbkf-process-step-title"> <?php echo get_sub_field('title'); ?></div>

                    <div class="pbkf-process-step-desc"> <?php echo get_sub_field('content'); ?></div>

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


    <section class="pbkf-final-cta-section">



        <svg class="pbkf-final-cta-decor pbkf-fc-decor-1" viewBox="0 0 100 120" fill="none"

            xmlns="http://www.w3.org/2000/svg">

            <path

                d="M50 5C30 5 15 25 15 50C15 75 30 100 45 110C50 113 55 110 53 103C50 92 42 88 42 72C42 58 55 55 65 55C82 55 90 42 90 30C90 15 72 5 50 5Z"

                stroke="#56B34D" stroke-width="4" />

        </svg>

        <svg class="pbkf-final-cta-decor pbkf-fc-decor-2" viewBox="0 0 100 120" fill="none"

            xmlns="http://www.w3.org/2000/svg">

            <path

                d="M50 5C30 5 15 25 15 50C15 75 30 100 45 110C50 113 55 110 53 103C50 92 42 88 42 72C42 58 55 55 65 55C82 55 90 42 90 30C90 15 72 5 50 5Z"

                stroke="#FFFFFF" stroke-width="4" />

        </svg>



        <div class="pbkf-container">

            <div class="pbkf-final-cta-inner">
                <div class="content">
                    <span class="eyebrow"><?php the_field('join_our_mission_title'); ?></span>
                    <?php the_field('join_our_mission_sub_title'); ?>
                </div>

                <div class="pbkf-final-cta-desc">

                    <?php the_field('join_our_mission_content'); ?>

                </div>

                <div class="pbkf-final-cta-buttons">

                    <a href="#" class="pbkf-btn-primary">

                        <?php the_field('join_mission_button_one'); ?>

                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">

                            <path

                                d="M12 21s-7.5-4.7-10-9.6C.4 7.8 2.4 4 6.2 4c2 0 3.5 1 4.8 2.7C12.3 5 13.8 4 15.8 4c3.8 0 5.8 3.8 4.2 7.4C19.5 16.3 12 21 12 21Z"

                                fill="#fff" />

                        </svg>

                    </a>

                    <a href="#" class="pbkf-btn-outline">

                        <?php the_field('join_our_mission_button_two'); ?>

                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">

                            <path d="M5 12h14M13 6l6 6-6 6" stroke="#fff" stroke-width="2.2" stroke-linecap="round"

                                stroke-linejoin="round" />

                        </svg>

                    </a>

                </div>

            </div>

        </div>



    </section>



</div>

<?php get_footer(); ?>