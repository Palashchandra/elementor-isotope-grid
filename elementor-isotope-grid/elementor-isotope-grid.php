<?php
/**
 * Plugin Name: Elementor Custom Post Grid with Isotope
 * Description: Custom Elementor widget with post selection, category filter and Isotope filtering
 * Version: 1.0.0
 * Author: Palash chandra
 * Text Domain: elem-isotope-grid
 */

if (!defined('ABSPATH')) exit;

// Register the widget
function register_isotope_grid_widget($widgets_manager) {
    require_once(__DIR__ . '/widgets/isotope-grid-widget.php');
    $widgets_manager->register(new \Elementor_Isotope_Grid_Widget());
}
add_action('elementor/widgets/register', 'register_isotope_grid_widget');

// Enqueue scripts and styles
function isotope_grid_scripts() {
    // imagesLoaded
    wp_enqueue_script('imagesloaded', 'https://cdnjs.cloudflare.com/ajax/libs/jquery.imagesloaded/5.0.0/imagesloaded.pkgd.min.js', array('jquery'), '5.0.0', true);
    
    // Isotope
    wp_enqueue_script('isotope', 'https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/3.0.6/isotope.pkgd.min.js', array('jquery'), '3.0.6', true);
    
    // Custom script
    wp_enqueue_script('isotope-grid-custom', plugin_dir_url(__FILE__) . 'assets/js/isotope-grid.js', array('jquery', 'isotope', 'imagesloaded'), '1.0.0', true);
    
    // Custom styles
    wp_enqueue_style('isotope-grid-style', plugin_dir_url(__FILE__) . 'assets/css/isotope-grid.css', array(), '1.0.0');
}
add_action('wp_enqueue_scripts', 'isotope_grid_scripts');

// Create assets directory structure
function create_isotope_grid_assets() {
    $plugin_dir = plugin_dir_path(__FILE__);
    
    // Create directories
    if (!file_exists($plugin_dir . 'widgets')) {
        mkdir($plugin_dir . 'widgets', 0755, true);
    }
    if (!file_exists($plugin_dir . 'assets/js')) {
        mkdir($plugin_dir . 'assets/js', 0755, true);
    }
    if (!file_exists($plugin_dir . 'assets/css')) {
        mkdir($plugin_dir . 'assets/css', 0755, true);
    }
}

register_activation_hook(__FILE__, 'create_isotope_grid_assets');
