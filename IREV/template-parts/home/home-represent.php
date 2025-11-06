<?php
/**
 * Template Part: Home Represent
 */
?>

<section class="home_represent">
    <div class="home_represent_upperWrapper">
        <div class="home_represent_counter">
            <span class="home_represent_counter_timer"><?php the_field('represent_timer_text'); ?></span>
            
            <?php 
            $red_dot = get_field('represent_red_dot');
            if( $red_dot ): ?>
                <img class="home_represent_counter_red" src="<?php echo esc_url($red_dot['url']); ?>" alt="red dot" />
            <?php else: ?>
                <img class="home_represent_counter_red" src="<?php echo esc_url(get_theme_file_uri('src/icons/dot.svg')); ?>" />
            <?php endif; ?>
            
            <?php 
            $yellow_dot = get_field('represent_yellow_dot');
            if( $yellow_dot ): ?>
                <img class="home_represent_counter_yellow" src="<?php echo esc_url($yellow_dot['url']); ?>" alt="yellow dot" />
            <?php else: ?>
                <img class="home_represent_counter_yellow" src="<?php echo esc_url(get_theme_file_uri('src/icons/yellowDot.svg')); ?>" />
            <?php endif; ?>
            
            <?php 
            $green_dot = get_field('represent_green_dot');
            if( $green_dot ): ?>
                <img class="home_represent_counter_green" src="<?php echo esc_url($green_dot['url']); ?>" alt="green dot" />
            <?php else: ?>
                <img class="home_represent_counter_green" src="<?php echo esc_url(get_theme_file_uri('src/icons/greenDot.svg')); ?>" />
            <?php endif; ?>
            
            <span class="home_represent_counter_go">
                <?php the_field('represent_go_text'); ?>
            </span>
        </div>
        
        <div class="home_represent_general">
            <h1 class="home_represent_general_slogan">
                <?php the_field('represent_main_slogan'); ?>
            </h1>
            
            <div class="home_represent_form_container">
                <form class="home_represent_form">
                    <input
                        type="email"
                        placeholder="<?php the_field('represent_input_placeholder'); ?>"
                        class="home_represent_form_container_input"
                    />
                    <button
                        class="home_represent_form_container_button"
                        type="submit">
                        <?php the_field('represent_button_text'); ?>
                    </button>
                </form>
                <span>
                    <?php the_field('represent_slots_text'); ?>
                </span>
            </div>
        </div>
    </div>
    
    <div class="home_represent_rate">
        <div class="home_represent_rate_avatars">
            <?php
            $avatars_text = get_field('represent_avatars');
            if( $avatars_text ) {
                $avatars = explode("\n", $avatars_text);
                foreach( $avatars as $avatar ) {
                    $avatar = trim($avatar);
                    if( !empty($avatar) ) {
                        echo '<img src="' . esc_url(get_theme_file_uri('src/icons/' . $avatar)) . '" />';
                    }
                }
            } else {
                // Аватары по умолчанию
                $default_avatars = ['avatar1.svg', 'avatar2.svg', 'avatar3.svg', 'avatar4.svg', 'avatar5.svg', 'avatar6.svg'];
                foreach( $default_avatars as $avatar ) {
                    echo '<img src="' . esc_url(get_theme_file_uri('src/icons/' . $avatar)) . '" />';
                }
            }
            ?>
        </div>
        
        <?php 
        $rating_image = get_field('represent_rating_image');
        if( $rating_image ): ?>
            <img class="home_represent_rate_rating" src="<?php echo esc_url($rating_image['url']); ?>" alt="rating" />
        <?php else: ?>
            <img class="home_represent_rate_rating" src="<?php echo esc_url(get_theme_file_uri('src/icons/stars.svg')); ?>" />
        <?php endif; ?>
        
        <span>
            <?php the_field('represent_rating_text'); ?>
        </span>
    </div>
    
    <div class="home_represent_lowerWrapper">
        <span class="home_represent_lowerWrapper_text">
            <?php the_field('represent_lower_text'); ?>
        </span>
        
        <div class="home_represent_lowerWrapper_video">
            <div class="video_cont">
                <?php 
                $video_file = get_field('represent_video_file');
                if( $video_file ): ?>
                    <video width="100%">
                        <source src="<?php echo esc_url($video_file); ?>" type="video/mp4">
                    </video>
                <?php else: ?>
                    <video width="100%">
                        <source src="<?php echo esc_url(get_theme_file_uri('src/video/sample-15s.mp4')); ?>" type="video/mp4">
                    </video>
                <?php endif; ?>
                
                <?php 
                $play_icon = get_field('represent_play_icon');
                if( $play_icon ): ?>
                    <img src="<?php echo esc_url($play_icon['url']); ?>" alt="play" />
                <?php else: ?>
                    <img src="<?php echo esc_url(get_theme_file_uri('src/icons/playbutton.svg')); ?>" alt="play" />
                <?php endif; ?>
            </div>
            
            <div class="video_player">
                <span><?php the_field('represent_video_timer'); ?></span>
                <button>
                    <?php 
                    $play_button_icon = get_field('represent_play_button_icon');
                    if( $play_button_icon ): ?>
                        <img src="<?php echo esc_url($play_button_icon['url']); ?>" alt="play" />
                    <?php else: ?>
                        <img src="<?php echo esc_url(get_theme_file_uri('src/icons/play.svg')); ?>" alt="play" />
                    <?php endif; ?>
                </button>
            </div>
        </div>
    </div>
    
    <?php 
    $background_image = get_field('represent_background_image');
    if( $background_image ): ?>
        <img
            class="home_represent_backgroundImg"
            src="<?php echo esc_url($background_image['url']); ?>"
            alt="backgroundimage"
        />
    <?php else: ?>
        <img
            class="home_represent_backgroundImg"
            src="<?php echo esc_url(get_theme_file_uri('src/icons/gradientGlobes.svg')); ?>"
            alt="backgroundimage"
        />
    <?php endif; ?>
</section>