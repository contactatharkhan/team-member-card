<?php
/**
 * Plugin Name: Team Member Card
 * Description: Custom Elementor widget that displays a team member card.
 * Version: 1.0
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) exit;

final class Team_Member_Card_Plugin {

    public function __construct() {
        // Run after all plugins are loaded
        add_action( 'plugins_loaded', [ $this, 'init' ] );
    }

    public function init() {

        // Make sure Elementor is loaded
        if ( ! did_action( 'elementor/loaded' ) ) {
            add_action( 'admin_notices', [ $this, 'elementor_required_notice' ] );
            return;
        }

        // Register widget only when Elementor is ready
        add_action( 'elementor/widgets/register', [ $this, 'register_widget' ] );

        // Frontend styles
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_styles' ] );
    }

    public function elementor_required_notice() {
        echo '<div class="notice notice-warning"><p><strong>Team Member Card</strong> requires Elementor to be installed and activated.</p></div>';
    }

    public function register_widget( $widgets_manager ) {

        // Load widget class file here (AFTER Elementor is loaded)
        require_once plugin_dir_path( __FILE__ ) . 'includes/class-team-member-widget.php';

        $widgets_manager->register( new \Team_Member_Widget() );
    }

    public function enqueue_styles() {
        wp_enqueue_style(
            'team-member-card-style',
            plugins_url( 'assets/css/team-member.css', __FILE__ )
        );
    }
}

new Team_Member_Card_Plugin();
