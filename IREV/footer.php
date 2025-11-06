<?php wp_footer(); ?>
<footer>
    <div class="footer_wrapper">
        <section class="footer_nav">
            <div class="footer_nav_list">
                <span class="footer_nav_list_title">PARTNER PLATFORM</span>
                <ul class="footer_nav_list_list">
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer-partner',
                        'container' => false,
                        'items_wrap' => '%3$s',
                        'fallback_cb' => false
                    ]);
                    ?>
                </ul>
            </div>
            <div class="footer_nav_list">
                <span class="footer_nav_list_title">SOLUTIONS</span>
                <ul class="footer_nav_list_list">
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer-solutions',
                        'container' => false,
                        'items_wrap' => '%3$s',
                        'fallback_cb' => false
                    ]);
                    ?>
                </ul>
            </div>
            <div class="footer_nav_list">
                <span class="footer_nav_list_title">COMPANY</span>
                <ul class="footer_nav_list_list">
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer-company',
                        'container' => false,
                        'items_wrap' => '%3$s',
                        'fallback_cb' => false
                    ]);
                    ?>
                </ul>
            </div>
            <div class="footer_nav_list">
                <span class="footer_nav_list_title">RESOURCES</span>
                <ul class="footer_nav_list_list">
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer-resources',
                        'container' => false,
                        'items_wrap' => '%3$s',
                        'fallback_cb' => false
                    ]);
                    ?>
                </ul>
            </div>
            <div class="footer_nav_list">
                <span class="footer_nav_list_title">LEGAL</span>
                <ul class="footer_nav_list_list">
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer-legal',
                        'container' => false,
                        'items_wrap' => '%3$s',
                        'fallback_cb' => false
                    ]);
                    ?>
                </ul>
            </div>
        </section>
        <div class="footer_lower">
            <span class="footer_lower_copyrighting">
                Copyrighting © 2025 IREV. All rights reserved.
            </span>
            <div>
                <a href="https://linkedin.com" target="_blank" rel="noopener">LINKEDIN</a>,
                <a href="https://facebook.com" target="_blank" rel="noopener">FACEBOOK</a>,
                <a href="https://instagram.com" target="_blank" rel="noopener">INSTAGRAM</a>,
                <a href="https://twitter.com" target="_blank" rel="noopener">X</a>
            </div>
        </div>
        <img class="footer_logo" src="<?php echo esc_url(get_theme_file_uri('src/icons/IREV.svg')); ?>"
        alt="irev" />
    </div>
</footer>
</body>
</html>