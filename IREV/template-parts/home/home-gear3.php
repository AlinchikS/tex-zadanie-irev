<?php
/**
 * Template Part: Home Gear3
 */
?>

<section class="home_gear3">
    <header class="home_gear_header">
        <span><?php the_field('gear3_header_text'); ?></span>
        <?php 
        $header_icon = get_field('gear3_header_icon');
        if( $header_icon ): ?>
            <img src="<?php echo esc_url($header_icon['url']); ?>" alt="<?php echo esc_attr($header_icon['alt']); ?>" />
        <?php else: ?>
            <img src="<?php echo esc_url(get_theme_file_uri('src/icons/gear3.svg')); ?>" />
        <?php endif; ?>
    </header>
    
    <div class="home_gear3_container">
        <h2><?php the_field('gear3_main_title'); ?></h2>
        <?php 
        $background = get_field('gear3_background');
        if( $background ): ?>
            <img class="home_gear3_background" src="<?php echo esc_url($background['url']); ?>" alt="<?php echo esc_attr($background['alt']); ?>"/>
        <?php else: ?>
            <img class="home_gear3_background" src="<?php echo esc_url(get_theme_file_uri('src/icons/gear3back.svg')); ?>"/>
        <?php endif; ?>
        
        <div class="home_gear3_clients">
            <div class="home_gear3_clients_avatar">
                <?php
                $clients_text = get_field('gear3_clients_list');
                $avatars = ['avatar1.svg', 'avatar2.svg', 'avatar3.svg', 'avatar4.svg', 'avatar5.svg', 'avatar6.svg'];
                $i = 0;
                
                if( $clients_text ) {
                    $clients = explode("\n", $clients_text);
                    foreach( $clients as $client_line ) {
                        $client_data = explode("|", trim($client_line));
                        if( count($client_data) >= 3 ) {
                            $name = $client_data[0];
                            $company = $client_data[1];
                            $client_id = $client_data[2];
                            $avatar = $avatars[$i] ?? 'avatar1.svg';
                            $selected = ($i == 3) ? 'selected' : ''; // 4й элемент выбран по умолчанию
                            ?>
                            <div class="avatar-item <?php echo $selected; ?>">
                                <button data-trigger="<?php echo esc_attr($client_id); ?>">
                                    <img src="<?php echo esc_url(get_theme_file_uri('src/icons/' . $avatar)); ?>"/>
                                </button>
                                <div class="tooltip"><?php echo esc_html($name); ?></div>
                            </div>
                            <?php
                            $i++;
                        }
                    }
                } else {
                    // Значения по умолчанию
                    $default_clients = [
                        ['Ethan Miller', 'bulls media', 'client1'],
                        ['Brandon Carter', 'bulls media', 'client2'],
                        ['Emily Clarke', 'bulls media', 'client3'],
                        ['Daniel Gram', 'bulls media', 'client4'],
                        ['Chloe Bennett', 'bulls media', 'client5'],
                        ['Dylan Cooper', 'bulls media', 'client6']
                    ];
                    
                    foreach( $default_clients as $index => $client_data ) {
                        $name = $client_data[0];
                        $company = $client_data[1];
                        $client_id = $client_data[2];
                        $avatar = $avatars[$index];
                        $selected = ($index == 3) ? 'selected' : '';
                        ?>
                        <div class="avatar-item <?php echo $selected; ?>">
                            <button data-trigger="<?php echo esc_attr($client_id); ?>">
                                <img src="<?php echo esc_url(get_theme_file_uri('src/icons/' . $avatar)); ?>"/>
                            </button>
                            <div class="tooltip"><?php echo esc_html($name); ?></div>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
        </div>

        <div class="home_gear3_reviews">
            <?php
            $reviews_text = get_field('gear3_reviews_list');
            $review_avatars = ['avatar1.svg', 'avatar2.svg', 'avatar3.svg', 'avatar4.svg', 'avatar5.svg', 'avatar6.svg'];
            $j = 0;
            
            if( $reviews_text ) {
                $reviews = explode("\n", $reviews_text);
                foreach( $reviews as $review_line ) {
                    $review_data = explode("|", trim($review_line));
                    if( count($review_data) >= 2 ) {
                        $client_id = $review_data[0];
                        $review_text = $review_data[1];
                        $selected = ($j == 3) ? 'selected' : '';
                        
                        // Находим имя клиента для этого отзыва
                        $client_name = "Client";
                        if( $clients_text ) {
                            $all_clients = explode("\n", $clients_text);
                            foreach( $all_clients as $client_line ) {
                                $client_data = explode("|", trim($client_line));
                                if( $client_data[2] == $client_id ) {
                                    $client_name = $client_data[0];
                                    break;
                                }
                            }
                        }
                        ?>
                        <div class="home_gear3_reviews_review <?php echo $selected; ?>" data-client="<?php echo esc_attr($client_id); ?>">
                            <span><?php echo esc_html($review_text); ?></span>
                            <div class="client">
                                <img src="<?php echo esc_url(get_theme_file_uri('src/icons/avatar4.svg')); ?>"/>
                                <div class="client_info">
                                    <span class="client_name"><?php echo esc_html($client_name); ?></span>
                                    <span class="client_additional">bulls media</span>
                                </div>
                            </div>
                        </div>
                        <?php
                        $j++;
                    }
                }
            } else {
                // Отзывы по умолчанию
                $default_reviews = [
                    ['client1', 'text 1'],
                    ['client2', 'text 2'],
                    ['client3', 'text 3'],
                    ['client4', 'IREV covers everything for the convenient and effective management of affiliate programs. We\'ve been very happy with the platform and support from day one. What comes to Lead Distribution tool, it became a game-changer for us. You wouldn\'t find the same convenience elsewhere.'],
                    ['client5', 'text4'],
                    ['client6', 'text 5']
                ];
                
                $default_clients = ['Ethan Miller', 'Brandon Carter', 'Emily Clarke', 'Daniel Gram', 'Chloe Bennett', 'Dylan Cooper'];
                
                foreach( $default_reviews as $index => $review_data ) {
                    $selected = ($index == 3) ? 'selected' : '';
                    ?>
                    <div class="home_gear3_reviews_review <?php echo $selected; ?>" data-client="<?php echo esc_attr($review_data[0]); ?>">
                        <span><?php echo esc_html($review_data[1]); ?></span>
                        <div class="client">
                            <img src="<?php echo esc_url(get_theme_file_uri('src/icons/avatar4.svg')); ?>"/>
                            <div class="client_info">
                                <span class="client_name"><?php echo esc_html($default_clients[$index]); ?></span>
                                <span class="client_additional">bulls media</span>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
    </div>

    <!-- Продолжение кода для нижней секции с кейсами -->
    <div class="home_gear3_lower_container">
        <h2><?php the_field('gear3_lower_title'); ?></h2>
        <?php 
        $lower_bg = get_field('gear3_lower_background');
        if( $lower_bg ): ?>
            <img class="back" src="<?php echo esc_url($lower_bg['url']); ?>" alt="<?php echo esc_attr($lower_bg['alt']); ?>"/>
        <?php else: ?>
            <img class="back" src="<?php echo esc_url(get_theme_file_uri('src/icons/gear3back2.svg')); ?>"/>
        <?php endif; ?>
        
        <div class="dashed_vertical"></div>
        <div class="dashed_horizontal"></div>
        <div class="lower_wrapper">
            <!-- Левый блок кейсов -->
            <div class="home_gear3_lower_left">
                <div class="dashed_vertical"></div>
                <div class="label">
                    <?php 
                    $left_icon = get_field('gear3_left_company_icon');
                    if( $left_icon ): ?>
                        <img src="<?php echo esc_url($left_icon['url']); ?>" alt="<?php echo esc_attr($left_icon['alt']); ?>"/>
                    <?php else: ?>
                        <img src="<?php echo esc_url(get_theme_file_uri('src/icons/playpartnersicon.svg')); ?>"/>
                    <?php endif; ?>
                    <div><?php the_field('gear3_left_company'); ?></div>
                </div>
                <span><?php the_field('gear3_left_description'); ?></span>
                <div class="cases_wraper">
                    <?php
                    $left_cases_text = get_field('gear3_left_cases');
                    $left_icons = ['ftds.svg', 'CR.svg', 'geos.svg'];
                    $k = 0;
                    
                    if( $left_cases_text ) {
                        $cases = explode("\n", $left_cases_text);
                        foreach( $cases as $case_line ) {
                            $case_data = explode("|", trim($case_line));
                            if( count($case_data) >= 2 ) {
                                $case_title = $case_data[0];
                                $case_text = $case_data[1];
                                $icon = $left_icons[$k] ?? 'ftds.svg';
                                ?>
                                <div class="case">
                                    <div class="dashed_vertical"></div>
                                    <div class="case_label">
                                        <img src="<?php echo esc_url(get_theme_file_uri('src/icons/' . $icon)); ?>"/>
                                        <span><?php echo esc_html($case_title); ?></span>
                                    </div>
                                    <span><?php echo esc_html($case_text); ?></span>
                                </div>
                                <?php
                                $k++;
                            }
                        }
                    } else {
                        // Кейсы по умолчанию
                        $default_left_cases = [
                            ['FTDS', 'x3.5 increase in FTDs in 6 months'],
                            ['CR', 'x6 times CR increased'],
                            ['geos', '150% increased in GEOS']
                        ];
                        
                        foreach( $default_left_cases as $index => $case_data ) {
                            $icon = $left_icons[$index] ?? 'ftds.svg';
                            ?>
                            <div class="case">
                                <div class="dashed_vertical"></div>
                                <div class="case_label">
                                    <img src="<?php echo esc_url(get_theme_file_uri('src/icons/' . $icon)); ?>"/>
                                    <span><?php echo esc_html($case_data[0]); ?></span>
                                </div>
                                <span><?php echo esc_html($case_data[1]); ?></span>
                            </div>
                            <?php
                        }
                    }
                    ?>
                </div>
                <button>
                    <?php 
                    $left_button_link = get_field('gear3_left_button_link');
                    if( $left_button_link ): ?>
                        <a href="<?php echo esc_url($left_button_link); ?>">
                    <?php endif; ?>
                    <?php the_field('gear3_left_button'); ?>
                    <?php if( $left_button_link ): ?>
                        </a>
                    <?php endif; ?>
                </button>
            </div>
            
            <!-- Правый блок кейсов -->
            <div class="home_gear3_lower_right">
                <div class="dashed_vertical"></div>
                <div class="label">
                    <?php 
                    $right_icon = get_field('gear3_right_company_icon');
                    if( $right_icon ): ?>
                        <img src="<?php echo esc_url($right_icon['url']); ?>" alt="<?php echo esc_attr($right_icon['alt']); ?>"/>
                    <?php else: ?>
                        <img src="<?php echo esc_url(get_theme_file_uri('src/icons/playpartnersicon.svg')); ?>"/>
                    <?php endif; ?>
                    <div><?php the_field('gear3_right_company'); ?></div>
                </div>
                <span><?php the_field('gear3_right_description'); ?></span>
            </div>
        </div>

        <div class="right_bottom">
            <div class="right_cases_wrapper">
                <?php
                $right_cases_text = get_field('gear3_right_cases');
                $m = 0;
                
                if( $right_cases_text ) {
                    $cases = explode("\n", $right_cases_text);
                    foreach( $cases as $case_line ) {
                        $case_data = explode("|", trim($case_line));
                        if( count($case_data) >= 2 ) {
                            $case_title = $case_data[0];
                            $case_text = $case_data[1];
                            ?>
                            <div class="case">
                                <div class="dashed_vertical"></div>
                                <div class="case_label">
                                    <span><?php echo esc_html($case_title); ?></span>
                                </div>
                                <span><?php echo esc_html($case_text); ?></span>
                            </div>
                            <?php
                            $m++;
                        }
                    }
                } else {
                    // Кейсы по умолчанию
                    $default_right_cases = [
                        ['750 %', 'reduction in onboarding time'],
                        ['$ 1-3 MLN', 'discrepancy losses prevented'],
                        ['20 +', 'operators covered']
                    ];
                    
                    foreach( $default_right_cases as $case_data ) {
                        ?>
                        <div class="case">
                            <div class="dashed_vertical"></div>
                            <div class="case_label">
                                <span><?php echo esc_html($case_data[0]); ?></span>
                            </div>
                            <span><?php echo esc_html($case_data[1]); ?></span>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
            <button>
                <?php 
                $right_button_link = get_field('gear3_right_button_link');
                if( $right_button_link ): ?>
                    <a href="<?php echo esc_url($right_button_link); ?>">
                <?php endif; ?>
                <?php the_field('gear3_right_button'); ?>
                <?php if( $right_button_link ): ?>
                    </a>
                <?php endif; ?>
            </button>
        </div>
    </div>
</section>