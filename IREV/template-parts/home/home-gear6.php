<?php
/**
 * Template Part: Home Gear6
 */
?>

<section class="home_gear6">
    <header class="home_gear_header">
        <span><?php the_field('gear6_header_text'); ?></span>
        <?php 
            $header_icon = get_field('gear6_header_icon');
            if( $header_icon ): ?>
                <img src="<?php echo esc_url($header_icon['url']); ?>" alt="<?php echo esc_attr($header_icon['alt']); ?>" />
            <?php else: ?>
                <img src="<?php echo esc_url(get_theme_file_uri('src/icons/gear6.svg')); ?>" />
        <?php endif; ?>
    </header>
    <div class="home_gear6_container">
        <h2><?php the_field('gear6_main_title'); ?></h2>
        <button class="open_modal"><?php the_field('gear6_button_text'); ?></button>
        
        <?php 
        $background_image = get_field('gear6_background_image');
        if( $background_image ): ?>
            <img src="<?php echo esc_url($background_image['url']); ?>" alt="<?php echo esc_attr($background_image['alt']); ?>" />
        <?php else: ?>
            <img src="<?php echo esc_url(get_theme_file_uri('src/icons/gear6back.svg')); ?>" />
        <?php endif; ?>
    </div>
</section>