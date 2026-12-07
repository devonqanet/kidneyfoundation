<?php

/**
 * Template Name: Contact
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

<div class="pbkf-contact-page">



    <!-- =========================================================

       HERO SECTION

  ========================================================== -->

    <section class="pbkf-contact-hero">

        <div class="pbkf-hero-decor">

            <svg class="pbkf-decor-1" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.5">

                <path

                    d="M12 21s-7-4.4-9.5-9C.6 8.1 3 4 7 4c2 0 3.6 1.1 5 3 1.4-1.9 3-3 5-3 4 0 6.4 4.1 4.5 8-2.5 4.6-9.5 9-9.5 9z" />

            </svg>

            <svg class="pbkf-decor-2" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.5">

                <circle cx="12" cy="12" r="9" />

                <path d="M12 7v5l3 3" />

            </svg>

            <svg class="pbkf-decor-3" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.5">

                <path

                    d="M12 21s-7-4.4-9.5-9C.6 8.1 3 4 7 4c2 0 3.6 1.1 5 3 1.4-1.9 3-3 5-3 4 0 6.4 4.1 4.5 8-2.5 4.6-9.5 9-9.5 9z" />

            </svg>

            <svg class="pbkf-decor-4" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.5">

                <path d="M4 13c0-4.4 3.6-8 8-8s8 3.6 8 8-8 8-8 8-8-3.6-8-8z" />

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

                <path d="M0,64 C240,120 480,10 720,40 C960,70 1200,120 1440,50 L1440,110 L0,110 Z" fill="#FFFFFF" />

            </svg>

        </div>

    </section>



    <!-- =========================================================

       CONTACT INFO + FORM SECTION

  ========================================================== -->

    <section class="pbkf-contact-info-section pbkf-section-pad">

        <div class="pbkf-inner-container">

            <div class="content">
                <span class="eyebrow"><?php the_field('get_in_touch_title'); ?></span>
                <?php the_field('get_in_touch_subtitle'); ?>
            </div>



            <div class="pbkf-contact-info-grid">



                <!-- LEFT: Info Cards -->

                <div class="pbkf-info-cards-col">



                    <div class="pbkf-info-card">

                        <div class="pbkf-info-icon">

                            <svg viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8"

                                stroke-linecap="round" stroke-linejoin="round">

                                <path d="M21 10c0 6-9 12-9 12S3 16 3 10a9 9 0 0 1 18 0z" />

                                <circle cx="12" cy="10" r="3" />

                            </svg>

                        </div>

                        <div class="pbkf-info-text">

                            <div class="pbkf-info-heading-wrap">

                                <h3 class="pbkf-info-heading">Corporate Office Address</h3>

                            </div>

                            <div class="pbkf-info-detail-wrap">

                                <p class="pbkf-info-detail"><?php the_field('corporate_office_address', 'options'); ?></p>

                            </div>

                        </div>

                    </div>

                    <div class="pbkf-info-card">

                        <div class="pbkf-info-icon">

                            <svg viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8"

                                stroke-linecap="round" stroke-linejoin="round">

                                <path d="M21 10c0 6-9 12-9 12S3 16 3 10a9 9 0 0 1 18 0z" />

                                <circle cx="12" cy="10" r="3" />

                            </svg>

                        </div>

                        <div class="pbkf-info-text">

                            <div class="pbkf-info-heading-wrap">

                                <h3 class="pbkf-info-heading">Operations Office Address</h3>

                            </div>

                            <div class="pbkf-info-detail-wrap">

                                <p class="pbkf-info-detail"><?php the_field('operations_office_address', 'options'); ?></p>

                            </div>

                        </div>

                    </div>



                    <div class="pbkf-info-card">

                        <div class="pbkf-info-icon">

                            <svg viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8"

                                stroke-linecap="round" stroke-linejoin="round">

                                <path

                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />

                            </svg>

                        </div>

                        <div class="pbkf-info-text">

                            <div class="pbkf-info-heading-wrap">

                                <h3 class="pbkf-info-heading">Phone Number</h3>

                            </div>

                            <div class="pbkf-info-detail-wrap">

                                <p class="pbkf-info-detail"><?php the_field('phone_number', 'options'); ?></p>

                            </div>

                        </div>

                    </div>



                    <div class="pbkf-info-card">

                        <div class="pbkf-info-icon">

                            <svg viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8"

                                stroke-linecap="round" stroke-linejoin="round">

                                <path d="M4 4h16v16H4z" opacity="0" />

                                <path d="M22 6l-10 7L2 6" />

                                <rect x="2" y="4" width="20" height="16" rx="2" />

                            </svg>

                        </div>

                        <div class="pbkf-info-text">

                            <div class="pbkf-info-heading-wrap">

                                <h3 class="pbkf-info-heading">Email Address</h3>

                            </div>

                            <div class="pbkf-info-detail-wrap">

                                <p class="pbkf-info-detail">
                                    <a href="#"><?php the_field('email_one', 'options'); ?></a>
                                    <a href="#"><?php the_field('email_two', 'options'); ?></a>

                                </p>

                            </div>

                        </div>

                    </div>



                    <div class="pbkf-info-card">

                        <div class="pbkf-info-icon">

                            <svg viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8"

                                stroke-linecap="round" stroke-linejoin="round">

                                <circle cx="12" cy="12" r="9" />

                                <path d="M12 7v5l3 3" />

                            </svg>

                        </div>

                        <div class="pbkf-info-text">

                            <div class="pbkf-info-heading-wrap">

                                <h3 class="pbkf-info-heading">Office Hours</h3>

                            </div>

                            <div class="pbkf-info-detail-wrap">
                                <?php
                                    if (have_rows('office_hours', 'options')):
                                        // Loop through rows.
                            
                                        while (have_rows('office_hours', 'options')) : the_row();
                                ?>
                                <p class="pbkf-info-detail"><?php echo get_sub_field('days', 'options'); ?>: <?php echo get_sub_field('time', 'options'); ?>
                                </p>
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




                </div>



                <!-- RIGHT: Contact Form -->

                <div class="pbkf-contact-form-wrap">

                    <div class="pbkf-form-heading-wrap">

                        <h3 class="pbkf-form-heading"><?php the_field('contact_form_title'); ?></h3>

                    </div>

                    <div class="pbkf-form-subtext-wrap">

                        <p class="pbkf-form-subtext"><?php the_field('contact_form_subtitle'); ?></p>

                    </div>



                    <?php echo do_shortcode('[contact-form-7 id="4ccea02" title="Contact form 1"]'); ?>

                    <div class="pbkf-info-card pbkf-info-emergency">

                        <div class="pbkf-info-icon">

                            <svg viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="1.8"

                                stroke-linecap="round" stroke-linejoin="round">

                                <path d="M22 12h-4l-3 9L9 3l-3 9H2" />

                            </svg>

                        </div>

                        <div class="pbkf-info-text">

                            <div class="pbkf-info-heading-wrap">

                                <h3 class="pbkf-info-heading">Emergency Contact</h3>

                            </div>

                            <div class="pbkf-info-detail-wrap">

                                <p class="pbkf-info-detail">24×7 Patient Helpline Managed by Kolkata Kidney Institute<br><?php the_field('emergency_contact', 'options'); ?></p>

                            </div>

                        </div>

                    </div>

                </div>





            </div>

        </div>

    </section>



    <!-- =========================================================

       GOOGLE MAP SECTION

  ========================================================== -->

    <section class="pbkf-map-section pbkf-section-pad">

        <div class="pbkf-inner-container">

            <div class="pbkf-map-container">

                <?php 
                    $map_iframe = get_field('map','option');
                    if( $map_iframe ){
                        echo $map_iframe;
                    }
                ?>

            </div>

        </div>

    </section>

</div>

<?php get_footer(); ?>