<?php
/**
 * Template Part: Home Gear4
 */
?>

<section class="home_gear4">
    <header class="home_gear_header">
        <span><?php the_field('gear4_header_text'); ?></span>
        <?php 
        $header_icon = get_field('gear4_header_icon');
        if( $header_icon ): ?>
            <img src="<?php echo esc_url($header_icon['url']); ?>" alt="<?php echo esc_attr($header_icon['alt']); ?>" />
        <?php else: ?>
            <img src="<?php echo esc_url(get_theme_file_uri('src/icons/gear4.svg')); ?>" />
        <?php endif; ?>
    </header>
    
    <div class="home_gear4_container">
        <?php 
        $star_image = get_field('gear4_star_image');
        if( $star_image ): ?>
            <img class="star1" src="<?php echo esc_url($star_image['url']); ?>" alt="<?php echo esc_attr($star_image['alt']); ?>" />
            <img class="star2" src="<?php echo esc_url($star_image['url']); ?>" alt="<?php echo esc_attr($star_image['alt']); ?>" />
            <img class="star3" src="<?php echo esc_url($star_image['url']); ?>" alt="<?php echo esc_attr($star_image['alt']); ?>" />
            <img class="star4" src="<?php echo esc_url($star_image['url']); ?>" alt="<?php echo esc_attr($star_image['alt']); ?>" />
        <?php else: ?>
            <img class="star1" src="<?php echo esc_url(get_theme_file_uri('src/icons/gear4star.svg')); ?>" />
            <img class="star2" src="<?php echo esc_url(get_theme_file_uri('src/icons/gear4star.svg')); ?>" />
            <img class="star3" src="<?php echo esc_url(get_theme_file_uri('src/icons/gear4star.svg')); ?>" />
            <img class="star4" src="<?php echo esc_url(get_theme_file_uri('src/icons/gear4star.svg')); ?>" />
        <?php endif; ?>
        
        <?php 
        $award_image = get_field('gear4_award_image');
        if( $award_image ): ?>
            <img src="<?php echo esc_url($award_image['url']); ?>" alt="<?php echo esc_attr($award_image['alt']); ?>" />
        <?php else: ?>
            <img src="<?php echo esc_url(get_theme_file_uri('src/icons/gear4award.svg')); ?>" />
        <?php endif; ?>
        
        <div class="text_wrapper">
            <span class="text_main"><?php the_field('gear4_main_text'); ?></span>
            <span class="text_additional"><?php the_field('gear4_additional_text'); ?></span>
        </div>
    </div>

    <div class="home_gear4_lower_container">
        <h2><?php the_field('gear4_lower_title'); ?></h2>
        
        <div class="home_gear4_lower_label_wrapper">
            <?php
            $industries_text = get_field('gear4_industries');
            $industry_classes = ['', '', 'third'];
            $circle_classes = [
                ['circle1', 'circle2'],
                ['circle3', 'circle4'], 
                ['circle5', '']
            ];
            
            if( $industries_text ) {
                $industries = explode("\n", $industries_text);
                foreach( $industries as $index => $industry_line ) {
                    $industry_data = explode("|", trim($industry_line));
                    if( count($industry_data) >= 2 ) {
                        $upper_text = $industry_data[0];
                        $lower_text = $industry_data[1];
                        $upper_number = $industry_data[2] ?? '';
                        $lower_number = $industry_data[3] ?? '';
                        $class = $industry_classes[$index] ?? '';
                        $circles = $circle_classes[$index] ?? ['', ''];
                        
                        $is_last = ($index === count($industries) - 1);
                        ?>
                        <div class="label <?php echo $class; ?>">
                            <div class="label_upper"><?php echo esc_html($upper_text); ?> <?php if($upper_number): ?>[<?php echo esc_html($upper_number); ?>]<?php endif; ?></div>
                            <div class="border">
                                <?php if($index === 0): ?>
                                    <div class="border_vertical">
                                        <?php if($circles[0]): ?><div class="upper_circle <?php echo $circles[0]; ?>"></div><?php endif; ?>
                                        <?php if($circles[1]): ?><div class="lower_circle <?php echo $circles[1]; ?>"></div><?php endif; ?>
                                    </div>
                                    <div class="border_horizontal"></div>
                                <?php else: ?>
                                    <div class="border_horizontal"></div>
                                    <div class="border_vertical second">
                                        <?php if($circles[0]): ?><div class="upper_circle <?php echo $circles[0]; ?>"></div><?php endif; ?>
                                        <?php if($circles[1]): ?><div class="lower_circle <?php echo $circles[1]; ?>"></div><?php endif; ?>
                                    </div>
                                    <?php if(!$is_last): ?>
                                        <div class="border_horizontal"></div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                            <div class="label_lower <?php echo $is_last ? 'last' : ''; ?>">
                                <?php if($is_last && empty($lower_text)): ?>
                                    <img src="<?php echo esc_url(get_theme_file_uri('src/icons/gear4logo.svg')); ?>" />
                                <?php else: ?>
                                    <?php echo esc_html($lower_text); ?> <?php if($lower_number): ?>[<?php echo esc_html($lower_number); ?>]<?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <?php if(!$is_last): ?>
                            <div class="border_link"></div>
                        <?php endif;
                    }
                }
            } else {
                // Индустрии по умолчанию
                $default_industries = [
                    ['IGAMING', 'COINS', '1', '2'],
                    ['FINANCE', 'E-COMMERCE', '3', '4'],
                    ['DATING', '', '5', '']
                ];
                
                foreach( $default_industries as $index => $industry_data ) {
                    $is_last = ($index === count($default_industries) - 1);
                    ?>
                    <div class="label <?php echo $industry_classes[$index]; ?>">
                        <div class="label_upper"><?php echo esc_html($industry_data[0]); ?> [<?php echo esc_html($industry_data[2]); ?>]</div>
                        <div class="border">
                            <?php if($index === 0): ?>
                                <div class="border_vertical">
                                    <div class="upper_circle circle1"></div>
                                    <div class="lower_circle circle2"></div>
                                </div>
                                <div class="border_horizontal"></div>
                            <?php else: ?>
                                <div class="border_horizontal"></div>
                                <div class="border_vertical second">
                                    <div class="upper_circle <?php echo $circle_classes[$index][0]; ?>"></div>
                                    <?php if($circle_classes[$index][1]): ?>
                                        <div class="lower_circle <?php echo $circle_classes[$index][1]; ?>"></div>
                                    <?php endif; ?>
                                </div>
                                <?php if(!$is_last): ?>
                                    <div class="border_horizontal"></div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        <div class="label_lower <?php echo $is_last ? 'last' : ''; ?>">
                            <?php if($is_last && empty($industry_data[1])): ?>
                                <img src="<?php echo esc_url(get_theme_file_uri('src/icons/gear4logo.svg')); ?>" />
                            <?php else: ?>
                                <?php echo esc_html($industry_data[1]); ?> <?php if($industry_data[3]): ?>[<?php echo esc_html($industry_data[3]); ?>]<?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if(!$is_last): ?>
                        <div class="border_link"></div>
                    <?php endif;
                }
            }
            ?>
        </div>

        <?php 
        $background_image = get_field('gear4_background_image');
        if( $background_image ): ?>
            <img class="gear4back" src="<?php echo esc_url($background_image['url']); ?>" alt="<?php echo esc_attr($background_image['alt']); ?>" />
        <?php else: ?>
            <img class="gear4back" src="<?php echo esc_url(get_theme_file_uri('src/icons/gear4back.svg')); ?>" />
        <?php endif; ?>
    </div>
</section>