<?php
/**
 * Template Part: Home Gear5
 */
?>

<section class="home_gear5">
    <header class="home_gear_header">
        <span><?php the_field('gear5_header_text'); ?></span>
        <?php 
        $header_icon = get_field('gear5_header_icon');
        if( $header_icon ): ?>
            <img src="<?php echo esc_url($header_icon['url']); ?>" alt="<?php echo esc_attr($header_icon['alt']); ?>" />
        <?php else: ?>
            <img src="<?php echo esc_url(get_theme_file_uri('src/icons/gear5.svg')); ?>" />
        <?php endif; ?>
    </header>
    
    <div class="home_gear5_container">
        <h2><?php the_field('gear5_main_title'); ?></h2>
        
        <div class="home_gear5_cards_container">
            <?php
            $cards_text = get_field('gear5_cards');
            $card_icons = ['card1.svg', 'card1.svg', 'card2.svg']; // Дефолтные иконки для карточек
            
            if( $cards_text ) {
                $cards = explode("---", $cards_text);
                $card_index = 0;
                
                foreach( $cards as $card_block ) {
                    $card_lines = explode("\n", trim($card_block));
                    if( count($card_lines) >= 2 ) {
                        // Первая строка - заголовок карточки
                        $header_data = explode("|", trim($card_lines[0]));
                        if( count($header_data) >= 5 ) {
                            $card_title = $header_data[0];
                            $card_description = $header_data[1];
                            $card_image = $header_data[2];
                            $card_icon = $header_data[3];
                            $button_text = $header_data[4];
                            $button_link = $header_data[5] ?? '#';
                            
                            // Остальные строки - пункты списка
                            $list_items = [];
                            for( $i = 1; $i < count($card_lines); $i++ ) {
                                $item_data = explode("|", trim($card_lines[$i]));
                                if( count($item_data) >= 3 ) {
                                    $list_items[] = [
                                        'title' => $item_data[0],
                                        'description' => $item_data[1],
                                        'number' => $item_data[2]
                                    ];
                                }
                            }
                            ?>
                            <div class="cards_card" data-card-index="<?php echo $card_index; ?>">
                                <?php if( $card_image ): ?>
                                    <img src="<?php echo esc_url(get_theme_file_uri('src/icons/' . $card_image)); ?>" />
                                <?php else: ?>
                                    <img src="<?php echo esc_url(get_theme_file_uri('src/icons/' . $card_icons[$card_index])); ?>" />
                                <?php endif; ?>
                                
                                <div class="card_label">
                                    <div class="card_label_wrapper">
                                        <?php if( $card_icon ): ?>
                                            <img src="<?php echo esc_url(get_theme_file_uri('src/icons/' . $card_icon)); ?>" />
                                        <?php endif; ?>
                                        <div><?php echo esc_html($card_title); ?></div>
                                    </div>
                                    <span><?php echo esc_html($card_description); ?></span>
                                </div>
                                
                                <?php if( !empty($list_items) ): ?>
                                    <ul>
                                        <?php foreach( $list_items as $item ): ?>
                                            <li>
                                                <span class="label_list_main">[<?php echo esc_html($item['number']); ?>] <?php echo esc_html($item['title']); ?></span>
                                                <span class="label_list_additional"><?php echo esc_html($item['description']); ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                                
                                <button>
                                    <?php if( $button_link && $button_link !== '#' ): ?>
                                        <a href="<?php echo esc_url($button_link); ?>">
                                    <?php endif; ?>
                                    <?php echo esc_html($button_text); ?>
                                    <?php if( $button_link && $button_link !== '#' ): ?>
                                        </a>
                                    <?php endif; ?>
                                </button>
                            </div>
                            <?php
                            $card_index++;
                        }
                    }
                }
            } else {
                // Карточки по умолчанию
                $default_cards = [
                    [
                        'title' => 'partner platform',
                        'description' => 'Start or scale your partner program',
                        'image' => 'card1.svg',
                        'icon' => 'gear5partnerplatform.svg',
                        'button_text' => 'learn more',
                        'button_link' => '#',
                        'items' => [
                            ['Advanced Analytics', 'Data-driven insights, robust partner management control', '1'],
                            ['Efficient Partner Management', 'Innovative tool for better affiliate partnerships', '2'],
                            ['Customisation and 360° Integration', 'Customisable options for efficient scaling', '3']
                        ]
                    ],
                    [
                        'title' => 'partner platform',
                        'description' => 'Start or scale your partner program',
                        'image' => 'card1.svg',
                        'icon' => 'gear5partnerplatform.svg',
                        'button_text' => 'learn more',
                        'button_link' => '#',
                        'items' => [
                            ['Advanced Analytics', 'Data-driven insights, robust partner management control', '1'],
                            ['Efficient Partner Management', 'Innovative tool for better affiliate partnerships', '2'],
                            ['Customisation and 360° Integration', 'Customisable options for efficient scaling', '3']
                        ]
                    ],
                    [
                        'title' => 'Lead Distribution',
                        'description' => 'Start or scale your partner program',
                        'image' => 'card2.svg',
                        'icon' => 'gear5lead.svg',
                        'button_text' => 'learn more',
                        'button_link' => '#',
                        'items' => [
                            ['Advanced Analytics', 'Data-driven insights, robust partner management control', '1'],
                            ['Efficient Partner Management', 'Innovative tool for better affiliate partnerships', '2'],
                            ['Customisation and 360° Integration', 'Customisable options for efficient scaling', '3']
                        ]
                    ]
                ];
                
                foreach( $default_cards as $index => $card ): ?>
                    <div class="cards_card" data-card-index="<?php echo $index; ?>">
                        <img src="<?php echo esc_url(get_theme_file_uri('src/icons/' . $card['image'])); ?>" />
                        <div class="card_label">
                            <div class="card_label_wrapper">
                                <img src="<?php echo esc_url(get_theme_file_uri('src/icons/' . $card['icon'])); ?>" />
                                <div><?php echo esc_html($card['title']); ?></div>
                            </div>
                            <span><?php echo esc_html($card['description']); ?></span>
                        </div>
                        <ul>
                            <?php foreach( $card['items'] as $item ): ?>
                                <li>
                                    <span class="label_list_main">[<?php echo esc_html($item[2]); ?>] <?php echo esc_html($item[0]); ?></span>
                                    <span class="label_list_additional"><?php echo esc_html($item[1]); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <button>
                            <?php if( $card['button_link'] && $card['button_link'] !== '#' ): ?>
                                <a href="<?php echo esc_url($card['button_link']); ?>">
                            <?php endif; ?>
                            <?php echo esc_html($card['button_text']); ?>
                            <?php if( $card['button_link'] && $card['button_link'] !== '#' ): ?>
                                </a>
                            <?php endif; ?>
                        </button>
                    </div>
                <?php
                endforeach;
            }
            ?>
        </div>
    </div>

    <div class="home_gear5_lower_container">
        <?php 
        $background_image = get_field('gear5_background_image');
        if( $background_image ): ?>
            <img src="<?php echo esc_url($background_image['url']); ?>" alt="<?php echo esc_attr($background_image['alt']); ?>" />
        <?php else: ?>
            <img src="<?php echo esc_url(get_theme_file_uri('src/icons/gear5back.svg')); ?>" />
        <?php endif; ?>
        
        <h2><?php the_field('gear5_faq_title'); ?></h2>
        
        <div class="home_gear5_accordion">
            <?php
            $faq_text = get_field('gear5_faq_items');
            
            if( $faq_text ) {
                $faq_items = explode("\n", $faq_text);
                foreach( $faq_items as $faq_line ) {
                    $faq_data = explode("|", trim($faq_line));
                    if( count($faq_data) >= 2 ) {
                        $question = $faq_data[0];
                        $answer = $faq_data[1];
                        ?>
                        <div class="accordion_item">
                            <span><?php echo esc_html($question); ?></span>
                            <span class="text_opened"><?php echo esc_html($answer); ?></span>
                            <button>
                                <img class="open" src="<?php echo esc_url(get_theme_file_uri('src/icons/accordionopen.svg')); ?>" />
                                <img class="close" src="<?php echo esc_url(get_theme_file_uri('src/icons/close.svg')); ?>" />
                            </button>
                        </div>
                        <?php
                    }
                }
            } else {
                // FAQ по умолчанию
                $default_faq = [
                    [
                        'What is IREV?',
                        'In technical terms, IREV is a SaaS platform that allows brands to create, track and optimize partner programs, manage leads, and increase ad campaigns conversion rates. But behind every technology, there is a group of devoted people. And these people are also IREV.'
                    ],
                    [
                        'How much does IREV cost?',
                        'In technical terms, IREV is a SaaS platform that allows brands to create, track and optimize partner programs, manage leads, and increase ad campaigns conversion rates. But behind every technology, there is a group of devoted people. And these people are also IREV.'
                    ],
                    [
                        'How can I integrate IREV with my website?',
                        'In technical terms, IREV is a SaaS platform that allows brands to create, track and optimize partner programs, manage leads, and increase ad campaigns conversion rates. But behind every technology, there is a group of devoted people. And these people are also IREV.'
                    ],
                    [
                        'What types of business can benefit from IREV?',
                        'In technical terms, IREV is a SaaS platform that allows brands to create, track and optimize partner programs, manage leads, and increase ad campaigns conversion rates. But behind every technology, there is a group of devoted people. And these people are also IREV.'
                    ],
                    [
                        'Why choose IREV over other platforms?',
                        'In technical terms, IREV is a SaaS platform that allows brands to create, track and optimize partner programs, manage leads, and increase ad campaigns conversion rates. But behind every technology, there is a group of devoted people. And these people are also IREV.'
                    ]
                ];
                
                foreach( $default_faq as $faq_item ): ?>
                    <div class="accordion_item">
                        <span><?php echo esc_html($faq_item[0]); ?></span>
                        <span class="text_opened"><?php echo esc_html($faq_item[1]); ?></span>
                        <button>
                            <img class="open" src="<?php echo esc_url(get_theme_file_uri('src/icons/accordionopen.svg')); ?>" />
                            <img class="close" src="<?php echo esc_url(get_theme_file_uri('src/icons/close.svg')); ?>" />
                        </button>
                    </div>
                <?php
                endforeach;
            }
            ?>
        </div>
    </div>
</section>