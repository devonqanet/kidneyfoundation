<?php

/**
 * Template Name: Home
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

<!-- ================= HERO / BANNER ================= -->
<?php
$args = array(
    'post_type' => 'banners',
    'posts_per_page' => -1,
);
$banner_query = new WP_Query($args);
$count = 0; // Needed for the 'active' class and indicators

if ($banner_query->have_posts()) : while ($banner_query->have_posts()) : $banner_query->the_post();
        $post_id = get_the_ID();
?>

        <?php $bg_url = get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>
        <section class="pbf-hero" style="background-image: url('<?php echo esc_url($bg_url); ?>');">
            <div class="container">

                <!-- Top right lockup -->
                <div class="together-lockup">
                    <?php the_field('right_content', $post_id); ?>
                    <?php $svg_icon = get_field('right_content_icon', $post_id);
                    if ($svg_icon) {
                        // If your ACF field is set to return an Image URL or an HTML/Text block
                        echo $svg_icon;
                    }
                    ?>
                </div>

                <!-- Left content -->
                <div class="left-content">


                    <div class="brand-row">
                        <img src="images/obj-1.png" alt="">
                        <span class="brand-title">Forever</span>
                    </div>

                    <div class="grateful">Grateful
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12 21C12 21 3 14.6 3 8.9C3 5.6 5.6 3 8.7 3C10.5 3 12 4 12 4C12 4 13.5 3 15.3 3C18.4 3 21 5.6 21 8.9C21 14.6 12 21 12 21Z"
                                stroke="#0E5FA8" stroke-width="1.6" />
                        </svg>
                    </div>

                    <div class="divider">
                        <span class="line"></span>
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12 21C12 21 3 14.6 3 8.9C3 5.6 5.6 3 8.7 3C10.5 3 12 4 12 4C12 4 13.5 3 15.3 3C18.4 3 21 5.6 21 8.9C21 14.6 12 21 12 21Z"
                                fill="#3AA359" />
                        </svg>
                        <span class="line"></span>
                    </div>

                    <h4 class="tagline">To the <span class="blue">Donor.</span> To the <span class="green">NGO.</span> To
                        <span class="blue">Life.</span>
                    </h4>

                    <p class="subtext">
                        Your support gave me a second chance.<br>
                        My new kidney, my new life.
                    </p>

                    <div class="thankyou-bar">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="64"
                            height="64"
                            viewBox="0 0 24 24"
                            fill="none">
                            <path
                                d="M12 20.5L10.55 19.18C5.4 14.52 2 11.46 2 7.75C2 4.69 4.42 2.5 7.5 2.5C9.24 2.5 10.91 3.31 12 4.59C13.09 3.31 14.76 2.5 16.5 2.5C19.58 2.5 22 4.69 22 7.75C22 11.46 18.6 14.52 13.45 19.18L12 20.5Z"
                                stroke="#FFFFFF"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        <div class="txt">
                            <b>Thank you for being</b>
                            the reason I live and smile again.
                        </div>
                    </div>

                    <?php if (have_rows('objects', $post_id)): ?>
                        <div class="icon-row">
                            <?php while (have_rows('objects', $post_id)) : the_row();
                                $icon = get_sub_field('image');
                                $text = get_sub_field('image_text');
                            ?>
                                <div class="icon-item">
                                    <?php if ($icon): ?>
                                        <img src="<?php echo esc_url($icon); ?>" alt="<?php echo esc_attr($text); ?>">
                                    <?php endif; ?>
                                    <?php if ($text): ?>
                                        <span><?php echo esc_html($text); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="line-1"></div>
                        <?php endwhile;
                        endif; ?>
                        <!-- <div class="icon-item">
                    <img src="images/obj-2.png" alt="">
                    <span>We Support</span>
                </div>
                <div class="line-1"></div>
                <div class="icon-item">
                    <img src="images/obj-1.png" alt="">
                    <span>We Save Lives</span>
                </div>
                <div class="line-1"></div>
                <div class="icon-item">
                    <img src="images/obj-3.png" alt="">
                    <span>We Restore Hope</span>
                </div> -->
                        </div>
                </div>
            </div>
        </section>
<?php $count++;
    endwhile;
    wp_reset_postdata();
endif; ?>

<!-- ==========================About-section================================= -->

<section class="about-section">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="collage">
                    <div class="img-top">
                        <img src="<?php the_field('about_image_two'); ?>" alt="Doctor talking with patient">
                    </div>
                    <div class="img-bottom">
                        <img src="<?php the_field('about_image_one'); ?>" alt="Family supporting patient">
                    </div>
                    <div class="badge-experience">
                        <?php the_field('about_small_content'); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="content">
                    <span class="eyebrow"><?php the_field('home_about_title'); ?></span>
                    <?php the_field('home_about_content'); ?>

                    <div class="expert-panel">
                        <div class="expert-text">
                            <div class="expert-label">Expert Talk:</div>
                            <?php the_field('about_expert_content'); ?>
                            <div class="expert-name"><?php the_field('about_expert_name'); ?></div>
                        </div>
                        <div class="expert-photo">
                            <img src="<?php the_field('about_expert_image'); ?>" alt="<?php the_field('about_expert_name'); ?>">
                        </div>
                    </div>

                    <hr class="divider">

                    <div class="cta-row">
                        <a href="<?php echo esc_url(get_the_permalink('11')); ?>" class="btn-more"><?php the_field('about_button_one'); ?></a>
                        <button type="button" class="watch-videos" id="watchVideosBtn">
                            <span class="play-circle">
                                <svg viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </span>
                            <?php the_field('about_button_two'); ?>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Video Popup Modal -->
<div class="video-modal" id="videoModal">
    <div class="video-modal-content">
        <button type="button" class="video-modal-close" id="videoModalClose" aria-label="Close video">&times;</button>
        <div class="video-wrap" id="videoWrap">
            <!-- iframe is injected on open so the video only loads/plays when needed -->
        </div>
    </div>
</div>

<!-- =============================Services-section=============================================== -->

<section class="services-wrap">
    <div class="container">
        <div class="content">
            <span class="eyebrow"><?php the_field('service_title'); ?></span>
            <?php the_field('service_content'); ?>
        </div>

        <?php
        $args = array(
            'post_type' => 'services',
            'posts_per_page' => 5,
            'order'          => 'ASC'
        );
        $service_query = new WP_Query($args);
        $count = 0; // Needed for the 'active' class and indicators
        ?>
        <div class="nav-arrows">
            <button class="prev-btn" aria-label="Previous">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 18l-6-6 6-6" />
                </svg>
            </button>
            <button class="next-btn" aria-label="Next">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 18l6-6-6-6" />
                </svg>
            </button>
        </div>

        <div class="services-slider">
            <?php if ($service_query->have_posts()) : while ($service_query->have_posts()) : $service_query->the_post();
                    $post_id = get_the_ID(); ?>
                    <div class="service-slide">
                        <div class="service-card">
                            <?php $image_url = get_the_post_thumbnail_url($post_id, 'full');
                            if ($image_url) :
                            ?>
                                <div class="card-bg" style="background-image:url('<?php echo esc_url($image_url); ?>')">
                                </div>
                            <?php
                            endif;
                            ?>
                            <div class="card-overlay"></div>
                            <div class="card-inner">
                                <div class="icon-badge">

                                    <?php
                                    $svg_icon = get_field('icon', $post_id);
                                    if ($svg_icon) {
                                        // If your ACF field is set to return an Image URL or an HTML/Text block
                                        echo $svg_icon;
                                    }
                                    ?>

                                </div>
                                <h3 class="service-title"><?php the_title(); ?></h3>
                                <p class="service-desc"><?php the_content(); ?></p>
                                <div class="service-footer">
                                    <a href="#" class="know-more">Know More</a>
                                    <span class="arrow-btn"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.5"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M7 17 17 7" />
                                            <path d="M7 7h10v10" />
                                        </svg></span>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php $count++;
                endwhile;
                wp_reset_postdata();
            endif; ?>
        </div>
    </div>
</section>
<!-- ==============================================impact-section============================================== -->

<section class="impact-section">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <!-- LEFT: feature list -->
                <div class="content">
                    <span class="eyebrow"><?php the_field('why_choose_us_title'); ?></span>
                    <?php the_field('why_choose_us_sub_title'); ?>
                </div>
                <div class="feature-card">
                    <?php
                    if (have_rows('feature')):
                        // Loop through rows.

                        while (have_rows('feature')) : the_row();
                    ?>
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <img src="<?php echo get_sub_field('icon'); ?>" alt="">
                                </div>
                                <div>
                                    <?php echo get_sub_field('content'); ?>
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
            <div class="col-md-6">
                <!-- RIGHT: overlapping images -->
                <div class="impact-visual">
                    <div class="visual-main">
                        <img src="<?php the_field('why_choose_image_one'); ?>" alt="Kidney health camp seminar">
                    </div>
                    <div class="visual-secondary">
                        <img src="<?php the_field('why_choose_image_two'); ?>" alt="Health checkup">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==============================================impact-section============================================== -->

<section class="work-benefits">
    <div class="container">
        <!-- top row: heading + description/CTA -->
        <div class="row align-items-end mb-5 gy-4">
            <div class="col-lg-6">
                <div class="content">
                    <span class="eyebrow"><?php the_field('work_benefit_title'); ?></span>
                    <?php the_field('work_benefit_sub_title'); ?>
                </div>
            </div>
            <div class="col-lg-5 offset-lg-1 wb-description">
                <?php the_field('work_benefit_content'); ?>
                <a href="<?php echo esc_url(get_the_permalink('19')); ?>" class="btn-contact">Contact Us</a>
            </div>
        </div>

        <!-- card grid -->
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="wb-card">
                    <h3 class="stat-number" data-count="<?php the_field('work_benefit_left_count'); ?>" data-suffix="+">0</h3>
                    <div class="icon-circle">
                        <img src="<?php the_field('work_benefit_left_icon'); ?>" alt="">
                    </div>
                    <?php the_field('work_benefit_left_content'); ?>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="wb-card wb-image-card">
                    <img src="<?php the_field('work_benefit_image'); ?>" alt="Doctor with kidney transplant patient">
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="wb-card">
                    <div class="avatar-row">
                        <?php
                        if (have_rows('work_benefit_right_image')):
                            // Loop through rows.

                            while (have_rows('work_benefit_right_image')) : the_row();
                        ?>
                                <img src="<?php echo get_sub_field('images'); ?>" alt="Community member">
                        <?php
                            endwhile;

                        // No value.
                        else :
                        // Do something...
                        endif;
                        ?>
                    </div>
                    <?php the_field('work_benefit_right_content'); ?>
                    <ul class="wb-list">
                        <?php
                        if (have_rows('work_benefit_right_content_list')):
                            // Loop through rows.

                            while (have_rows('work_benefit_right_content_list')) : the_row();
                        ?>
                                <li>
                                    <?php echo get_sub_field('image'); ?>
                                    <?php echo get_sub_field('texts'); ?>
                                </li>
                        <?php
                            endwhile;

                        // No value.
                        else :
                        // Do something...
                        endif;
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="dbs-donate-banner">
    <div class="dbs-donate-banner__icon-circle">
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/kidneyfoundation-asset/images/healthcare.png" alt="">
    </div>

    <p>Be the Reason Someone Smiles Tomorrow</p>

    <a href="#" class="dbs-donate-banner__cta">
        Donate Now
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M12 21s-7.5-4.6-10-9.3C.5 8.2 2.4 4.5 6 4.1c2-.2 3.7 1 4.9 2.7C12.3 5 14 3.9 16 4.1c3.6.4 5.5 4.1 4 7.6C21.5 16.4 12 21 12 21z"
                stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </a>
</section>

<section class="op-our-programs">
    <div class="container">
        <div class="content">
            <span class="eyebrow"><?php the_field('our_programme_title'); ?></span>
            <?php the_field('our_programme_sub_title'); ?>

            <?php the_field('our_programme_content'); ?>
        </div>
        <div class="op-our-programs__slider">
            <?php
            $args = array(
                'post_type' => 'programmes',
                'posts_per_page' => -1,
            );
            $programme_query = new WP_Query($args);
            $count = 0; // Needed for the 'active' class and indicators

            if ($programme_query->have_posts()) : while ($programme_query->have_posts()) : $programme_query->the_post();
                    $post_id = get_the_ID();
            ?>
                    <div>
                        <?php $bg_url = get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>
                        <div class="op-our-programs__card op-our-programs__card--awareness"
                            style="background-image: url('<?php echo esc_url($bg_url); ?>');">
                            <span class="op-our-programs__date"><?php the_field('programme_date'); ?></span>
                            <span class="op-our-programs__arrow-badge">
                                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6 18L18 6M18 6H9M18 6v9" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <div class="op-our-programs__overlay">
                                <h3 class="op-our-programs__title"><?php the_title(); ?></h3>
                                <p class="op-our-programs__desc"><?php the_content(); ?></p>
                            </div>
                        </div>
                    </div>
            <?php $count++;
                endwhile;
                wp_reset_postdata();
            endif; ?>

        </div>
    </div>
</section>

<?php get_footer(); ?>