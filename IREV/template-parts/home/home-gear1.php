<?php
/**
 * Template Part: Home Gear1
 */
?>

<section class="home_gear1">
    <header class="home_gear_header">
        <span><?php the_field('gear1_header_text'); ?></span>
        <?php 
        $header_icon = get_field('gear1_header_icon');
        if( $header_icon ): ?>
            <img src="<?php echo esc_url($header_icon['url']); ?>" alt="<?php echo esc_attr($header_icon['alt']); ?>" />
        <?php else: ?>
            <img src="<?php echo esc_url(get_theme_file_uri('src/icons/gear1.svg')); ?>" />
        <?php endif; ?>
    </header>
    <div class="home_gear1_wrapper">
        <div class="home_gear1_info_container" data-section="1">
            <span class="home_gear1_info_label"><?php the_field('gear1_section1_label'); ?></span>
            <div class="home_gear1_info_text_container">
                <h2><?php the_field('gear1_section1_title'); ?></h2>
                <span class="home_gear1_info_text_container_text">
                    <span class="home_gear1_info_text_container_text_colored"><?php the_field('gear1_section1_colored_text'); ?>
                    </span>: <?php the_field('gear1_section1_text'); ?>
                </span>
            </div>
        </div>
        <div class="home_gear1_info_container" data-section="2">
            <span class="home_gear1_info_label"><?php the_field('gear1_section2_label'); ?></span>
            <div class="home_gear1_info_text_container">
                <h2><?php the_field('gear1_section2_title'); ?></h2>
                <span class="home_gear1_info_text_container_text">
                    <span class="home_gear1_info_text_container_text_colored"><?php the_field('gear1_section2_colored_text'); ?>
                    </span>: <?php the_field('gear1_section2_text'); ?>
                </span>
            </div>
        </div>
        <div class="home_gear1_info_container" data-section="3">
            <span class="home_gear1_info_label"><?php the_field('gear1_section3_label'); ?></span>
            <div class="home_gear1_info_text_container">
                <h2><?php the_field('gear1_section3_title'); ?></h2>
                <span class="home_gear1_info_text_container_text">
                    <span class="home_gear1_info_text_container_text_colored"><?php the_field('gear1_section3_colored_text'); ?>
                    </span>: <?php the_field('gear1_section3_text'); ?>
                </span>
            </div>
        </div>
        <div class="home_gear1_info_container" data-section="4">
            <span class="home_gear1_info_label"><?php the_field('gear1_section4_label'); ?></span>
            <div class="home_gear1_info_text_container">
                <h2><?php the_field('gear1_section4_title'); ?></h2>
                <span class="home_gear1_info_text_container_text">
                    <span class="home_gear1_info_text_container_text_colored"><?php the_field('gear1_section4_colored_text'); ?>
                    </span>: <?php the_field('gear1_section4_text'); ?>
                </span>
            </div>
        </div>
        <div class="home_gear1_info_container" data-section="5">
            <span class="home_gear1_info_label"><?php the_field('gear1_section5_label'); ?></span>
            <div class="home_gear1_info_text_container">
                <h2><?php the_field('gear1_section5_title'); ?></h2>
                <span class="home_gear1_info_text_container_text">
                    <span class="home_gear1_info_text_container_text_colored"><?php the_field('gear1_section5_colored_text'); ?>
                    </span>: <?php the_field('gear1_section5_text'); ?>
                </span>
            </div>
        </div>
    </div>
</section>