<?php
require_once get_template_directory() . '/inc/assets.php';

function irev_theme_setup() {
    add_theme_support('menus');

    // Регистрируем меню для шапки и подвала
    register_nav_menus(array(
        'header-product'    => 'Header: Product Dropdown',
        'header-solution'   => 'Header: Solution Dropdown',
        'header-pricing'    => 'Header: Pricing (single link)',
        'header-resources'  => 'Header: Resources Dropdown',
        'header-company'    => 'Header: Company Dropdown',

        'footer-partner'    => 'Footer: Partner Platform',
        'footer-solutions'  => 'Footer: Solutions',
        'footer-company'    => 'Footer: Company',
        'footer-resources'  => 'Footer: Resources',
        'footer-legal'      => 'Footer: Legal',
    ));
}
add_action('after_setup_theme', 'irev_theme_setup');