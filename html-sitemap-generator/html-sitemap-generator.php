<?php
/*
Plugin Name: HTML Sitemap Generator
Plugin URI: http://yourwebsite.com
Description: Generates an HTML sitemap (Pages, Posts, Categories) using a simple shortcode [html_sitemap].
Version: 1.1
Author: Your Name
Author URI: http://yourwebsite.com
License: GPL2
*/

if (!defined('ABSPATH')) exit; // Prevent direct access

// ---------- MAIN FUNCTION ----------
function hsg_generate_sitemap() {
    $output = '<div class="html-sitemap">';

    // Pages Section
    $pages = get_pages(array('sort_column' => 'menu_order'));
    if ($pages) {
        $output .= '<h2>📄 Pages</h2><ul>';
        foreach ($pages as $page) {
            $output .= '<li><a href="' . get_permalink($page->ID) . '">' . esc_html($page->post_title) . '</a></li>';
        }
        $output .= '</ul>';
    }

    // Posts Section
    $posts = get_posts(array('numberposts' => -1, 'post_status' => 'publish'));
    if ($posts) {
        $output .= '<h2>📰 Posts</h2><ul>';
        foreach ($posts as $post) {
            $output .= '<li><a href="' . get_permalink($post->ID) . '">' . esc_html($post->post_title) . '</a></li>';
        }
        $output .= '</ul>';
    }

    // Categories Section
    $categories = get_categories();
    if ($categories) {
        $output .= '<h2>📂 Categories</h2><ul>';
        foreach ($categories as $cat) {
            $output .= '<li><a href="' . get_category_link($cat->term_id) . '">' . esc_html($cat->name) . '</a></li>';
        }
        $output .= '</ul>';
    }

    $output .= '</div>';
    return $output;
}
add_shortcode('html_sitemap', 'hsg_generate_sitemap');

// ---------- ADD BASIC STYLING ----------
function hsg_enqueue_styles() {
    wp_register_style('hsg-style', false);
    wp_enqueue_style('hsg-style');
    $custom_css = "
        .html-sitemap h2 {
            color: #333;
            margin-top: 20px;
        }
        .html-sitemap ul {
            list-style-type: none;
            padding-left: 1rem;
        }
        .html-sitemap li {
            margin: 4px 0;
        }
        .html-sitemap a {
            text-decoration: none;
            color: #0073aa;
        }
        .html-sitemap a:hover {
            text-decoration: underline;
        }
    ";
    wp_add_inline_style('hsg-style', $custom_css);
}
add_action('wp_enqueue_scripts', 'hsg_enqueue_styles');
