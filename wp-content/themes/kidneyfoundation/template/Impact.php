<?php

/**
 * Template Name: Impact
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

<!-- ============================ IMPACT SECTION — copy this block into your page ============================ -->
<section class="impact-section" id="impact">
    <div class="impact-inner">

        <!-- 1. HEADER -->
        <div class="impact-header reveal">
            <?php the_content(); ?>
        </div>

        <!-- 2. HERO STAT STRIP -->
        <div class="impact-stats">

            <?php
                if (have_rows('impact_content')):
                    // Loop through rows.
        
                    while (have_rows('impact_content')) : the_row();
            ?>

            <div class="impact-card reveal" style="transition-delay:<?php echo get_sub_field('transition'); ?>;">
                <div class="impact-icon" style="background:#<?php echo get_sub_field('background'); ?>;">
                    <?php echo get_sub_field('icon'); ?>
                </div>
                <div class="impact-number"><span class="counter" data-target="<?php echo get_sub_field('count'); ?>">0</span><span class="suffix">+</span></div>
                <div class="impact-label"><?php echo get_sub_field('title'); ?></div>
                <div class="impact-desc"><?php echo get_sub_field('description'); ?></div>
                <div class="impact-bar-track">
                    <div class="impact-bar-fill" data-percent="<?php echo get_sub_field('percent'); ?>"></div>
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

        <!-- 3. WHERE YOUR SUPPORT GOES — donut breakdown -->
        <div class="impact-breakdown reveal">
            <div>
                <span class="breakdown-intro-tag"><?php the_field('transparency_title'); ?></span>
                <h3 class="breakdown-title"><?php the_field('transparency_subtitle'); ?></h3>
                <p class="breakdown-text">
                    <?php the_field('transparency_description'); ?>
                </p>

                <div class="breakdown-legend" id="breakdownLegend">
                    <?php
                        if (have_rows('transparency_content')):
                            // Loop through rows.
                
                            while (have_rows('transparency_content')) : the_row();
                    ?>
                    <div class="legend-row" data-segment="0">
                        <span class="legend-dot" style="background:#<?php echo get_sub_field('backgrond'); ?>;"></span>
                        <span>
                            <span class="legend-name"><?php echo get_sub_field('title'); ?></span>
                            <span class="legend-sub"><?php echo get_sub_field('desc'); ?></span>
                        </span>
                        <span class="legend-pct"><?php echo get_sub_field('percent'); ?>%</span>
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

            <!-- Animated SVG donut: each ring segment "draws itself in" on scroll, then legend hover highlights the matching segment -->
            <div class="donut-wrap" id="donutWrap">
                <svg class="donut-svg" viewBox="0 0 210 210">
                    <circle class="donut-track" cx="105" cy="105" r="80" stroke-width="24"></circle>
                    <g class="donut-ring-pulse">
                        <circle class="donut-seg" data-segment="0" cx="105" cy="105" r="80" stroke-width="24" stroke="#f4791f"></circle>
                        <circle class="donut-seg" data-segment="1" cx="105" cy="105" r="80" stroke-width="24" stroke="#0e2a5e"></circle>
                        <circle class="donut-seg" data-segment="2" cx="105" cy="105" r="80" stroke-width="24" stroke="#3fa14a"></circle>
                        <circle class="donut-seg" data-segment="3" cx="105" cy="105" r="80" stroke-width="24" stroke="#c7cedb"></circle>
                    </g>
                </svg>
                <div class="donut-center">
                    <span class="donut-center-number">₹<?php the_field('graph_count'); ?> Cr+</span>
                    <span class="donut-center-label"><?php the_field('graph_label'); ?></span>
                </div>
            </div>
        </div>

        <!-- 4. MILESTONE TIMELINE -->
        <div class="impact-timeline-wrap reveal">
            <div class="content">
                <?php the_field('our_journey_title'); ?>
            </div>

            <div class="timeline-track">
                <?php
                    if (have_rows('our_journey_content')):
                        // Loop through rows.
            
                        while (have_rows('our_journey_content')) : the_row();
                ?>
                <div class="timeline-item">
                    <div class="timeline-dot"><?php echo get_sub_field('sl_no'); ?></div>
                    <div class="timeline-year"><?php echo get_sub_field('year'); ?></div>
                    <div class="timeline-card-text"><?php echo get_sub_field('desc'); ?></div>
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


    </div>
</section>

<?php get_footer(); ?>