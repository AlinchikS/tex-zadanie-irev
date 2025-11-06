<?php
/**
 * Template Part: Home Gear2
 */
?>

<section class="home_gear2">
    <header class="home_gear_header">
        <span><?php the_field('gear2_header_text'); ?></span>
        <?php 
            $header_icon = get_field('gear2_header_icon');
            if( $header_icon ): ?>
                <img src="<?php echo esc_url($header_icon['url']); ?>" alt="<?php echo esc_attr($header_icon['alt']); ?>" />
            <?php else: ?>
                <img src="<?php echo esc_url(get_theme_file_uri('src/icons/gear2.svg')); ?>" />
        <?php endif; ?>
    </header>
    <div class="home_gear2_upper_container">
        <h2><?php the_field('gear2_upper_title'); ?></h2>
        <div class="home_gear2_upper_back">
            <div class="home_gear2_upper_credits">
                <div class="credits_scroll">
                    <div class="credits_track">
                        <div class="credits_group">
                            <?php 
                                $companies_text = get_field('gear2_companies_list');
                                if( $companies_text ) {
                                    $companies = explode("\n", $companies_text);
                                    foreach( $companies as $company ) {
                                        $company = trim($company);
                                        if( !empty($company) ) {
                                            echo '<span>' . esc_html($company) . '</span>';
                                        }
                                    }
                                } else {
                                    // Значения по умолчанию
                                    $default_companies = ['Rainmaker', 'OX Tech', 'Scale Final', 'Exness', 'Bulls Media', 'Play Partners'];
                                    foreach( $default_companies as $company ) {
                                        echo '<span>' . esc_html($company) . '</span>';
                                    }
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                $upper_bg = get_field('gear2_upper_background');
                if( $upper_bg ): ?>
                    <img src="<?php echo esc_url($upper_bg['url']); ?>" alt="<?php echo esc_attr($upper_bg['alt']); ?>" />
                <?php else: ?>
                    <img src="<?php echo esc_url(get_theme_file_uri('src/icons/homegear2back.svg')); ?>" />
            <?php endif; ?>
        </div>
    </div>
        <div class="home_gear2_lower_container">
            <div class="home_gear2_lower_container_nitro">
                <div class="nitro-effect">
                    <?php 
                        $nitro_img = get_field('gear2_nitro_image');
                        if( $nitro_img ): ?>
                            <img src="<?php echo esc_url($nitro_img['url']); ?>" alt="<?php echo esc_attr($nitro_img['alt']); ?>" />
                        <?php else: ?>
                            <img src="<?php echo esc_url(get_theme_file_uri('src/icons/nitro.png')); ?>" />
                    <?php endif; ?>
                </div>
                <span class="home_gear2_lower_container_rev"><?php the_field('gear2_rev_text'); ?></span>
            </div>
            <div class="home_gear2_lower_container_lower_wrapper">
                <span><?php the_field('gear2_lower_text'); ?></span>
                <button>
                    <?php 
                        $button_link = get_field('gear2_button_link');
                        if( $button_link ): ?>
                            <a href="<?php echo esc_url($button_link); ?>">
                        <?php endif; ?>
                        
                        <?php the_field('gear2_button_text'); ?>
                        
                        <?php if( $button_link ): ?>
                            </a>
                    <?php endif; ?>
                </button>
            </div>
        </div>
</section>