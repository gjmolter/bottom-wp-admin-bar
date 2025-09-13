<?php

/**
 * Plugin Name: Bottom WordPress Admin Bar
 * Description: Moves the WordPress admin bar to the bottom of the screen.
 * Version: 1.0
 * Author: Gabriel Molter
 */

function bottom_admin_bar_style()
{
    // Only load on front-end pages, not admin
    if (!is_admin()) {
        wp_enqueue_style('bottom-admin-bar', plugins_url('css/style.css', __FILE__));
    }
}

add_action('wp_enqueue_scripts', 'bottom_admin_bar_style');

function remove_admin_bar_margin()
{
    remove_action('wp_head', '_admin_bar_bump_cb');
}

add_action('get_header', 'remove_admin_bar_margin');