<?php
/**
 * Template Part: Home Represent Popup
 */

if( isset($_POST['cf7_submit']) ) {
    $to = get_option('admin_email');
    $subject = 'New Contact Form Submission';
    $message = "
        Business Name: {$_POST['business-name']}
        Name: {$_POST['your-name']}
        Email: {$_POST['your-email']}
        Telegram: {$_POST['your-telegram']}
        Phone: {$_POST['your-phone']}
        Vertical: {$_POST['your-vertical']}
        Needs: {$_POST['your-needs']}
    ";
    
    $sent = wp_mail($to, $subject, $message);
    
    if($sent) {
        $form_message = '<div class="form-success">Thank you for your message!</div>';
    } else {
        $form_message = '<div class="form-error">Sorry, there was an error sending your message.</div>';
    }
}
?>

<div class="home_popup_overlay">
    <div class="home_popup_content">
        <div class="home_popup_content_upper">
            <div class="home_popup_content_label">
                <div class="home_popup_content_label_wrapper">
                    <span><?php the_field('popup_timer_text'); ?></span>
                    <span class="home_popup_content_label_wrapper_counter">
                        <?php the_field('popup_timer_value'); ?>
                    </span>
                </div>
                <span><?php the_field('popup_discount_text'); ?></span>
            </div>
            <button><img src="<?php echo esc_url(get_theme_file_uri('src/icons/cancel.svg')); ?>" alt="cancel"/></button>
        </div>
        
        <h2><?php the_field('popup_main_title'); ?></h2>
        
        <div class="home_popup_content_lower">
            <form method="post">
                <div class="home_popup_content_form_inputs">
                    <input type="text" name="business-name" placeholder="Business name" required/>
                    <input type="text" name="your-name" placeholder="Name" required/>
                    <input type="email" name="your-email" placeholder="E-mail" required/>
                    <input type="text" name="your-telegram" placeholder="Telegram / WhatsApp"/>
                    <input type="tel" name="your-phone" placeholder="+ Phone Number"/>
                    <input type="text" name="your-vertical" placeholder="Vertical"/>
                    <input type="text" name="your-needs" placeholder="I am looking for"/>
                </div>
                
                <button type="submit" id="submitButton" name="cf7_submit"><?php the_field('popup_button_text'); ?></button>
                
                <div class="home_popup_content_form_container">
                    <div class="home_popup_content_form_checkbox">
                        <label class="checkbox">
                            <input type="checkbox" name="your-policy" id="policyCheckbox" required>
                        </label>
                        <span>
                            <p><?php the_field('popup_policy_text'); ?> </p>
                            <a href="<?php the_field('popup_policy_link'); ?>"><?php the_field('popup_policy_link_text'); ?></a>
                        </span>
                    </div>
                    <div class="home_popup_content_form_checkbox">
                        <label class="checkbox">
                            <input type="checkbox" name="your-promo" id="agreeCheckbox">
                        </label>
                        <span><?php the_field('popup_promo_text'); ?></span>
                    </div>
                </div>
            </form>
            
            <div class="home_popup_content_lower_rightcont">
                <div class="home_popup_content_lower_rightcont_video">
                    <?php 
                    $video_file = get_field('popup_video_file');
                    if( $video_file ): ?>
                        <video width="100%" id="popupVideo">
                            <source src="<?php echo esc_url($video_file); ?>" type="video/mp4">
                        </video>
                    <?php else: ?>
                        <video width="100%" id="popupVideo">
                            <source src="<?php echo esc_url(get_theme_file_uri('src/video/sample-15s.mp4')); ?>" type="video/mp4">
                        </video>
                    <?php endif; ?>
                    
                    <?php 
                    $play_icon = get_field('popup_play_icon');
                    if( $play_icon ): ?>
                        <img src="<?php echo esc_url($play_icon['url']); ?>" alt="play" />
                    <?php else: ?>
                        <img src="<?php echo esc_url(get_theme_file_uri('src/icons/playbutton.svg')); ?>" alt="play" />
                    <?php endif; ?>
                </div>
                
                <span><?php the_field('popup_video_title'); ?></span>
                
                <div class="home_popup_content_lower_rightcont_lower">
                    <div class="home_popup_content_lower_rightcont_lower_phrase">
                        <span>
                            <?php the_field('popup_review_text'); ?>
                        </span>
                        <?php 
                        $review_avatar = get_field('popup_review_avatar');
                        if( $review_avatar ): ?>
                            <img src="<?php echo esc_url($review_avatar['url']); ?>" alt="review" />
                        <?php else: ?>
                            <img src="<?php echo esc_url(get_theme_file_uri('src/icons/danielgram.svg')); ?>" alt="review" />
                        <?php endif; ?>
                    </div>
                    
                    <div class="home_popup_content_lower_rightcont_lower_award">
                        <?php 
                        $award_icon = get_field('popup_award_icon');
                        if( $award_icon ): ?>
                            <img src="<?php echo esc_url($award_icon['url']); ?>" alt="award" />
                        <?php else: ?>
                            <img src="<?php echo esc_url(get_theme_file_uri('src/icons/award.svg')); ?>" alt="award" />
                        <?php endif; ?>
                        
                        <span class="home_popup_content_lower_rightcont_lower_award_title"><?php the_field('popup_award_title'); ?></span>
                        <span class="home_popup_content_lower_rightcont_lower_award_text"><?php the_field('popup_award_text'); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal-overlay" id="modalOverlay">
    <div class="modal">
        <div class="modal-video">
            <?php 
            $video_file = get_field('popup_video_file');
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
            $play_icon = get_field('popup_play_icon');
            if( $play_icon ): ?>
                <img src="<?php echo esc_url($play_icon['url']); ?>" alt="play" />
            <?php else: ?>
                <img src="<?php echo esc_url(get_theme_file_uri('src/icons/playbutton.svg')); ?>" alt="play" />
            <?php endif; ?>
        </div>
        
        <form class="modal-form">
            <input type="email" class="form-input" placeholder="<?php the_field('popup_modal_placeholder'); ?>">
            <button class="form-button"><?php the_field('popup_modal_button_text'); ?></button>
        </form>
    </div>
</div>