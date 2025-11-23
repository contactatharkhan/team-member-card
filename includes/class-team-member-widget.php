<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Team_Member_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'team_member_card';
    }

    public function get_title() {
        return 'Team Member Card';
    }

    public function get_icon() {
        return 'eicon-person';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    protected function register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => 'Team Member Details',
            ]
        );

        $this->add_control(
            'name',
            [
                'label' => 'Name',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'John Doe',
            ]
        );

        $this->add_control(
            'role',
            [
                'label' => 'Role',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Developer',
            ]
        );

        $this->add_control(
            'bio',
            [
                'label' => 'Bio',
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Short bio goes here.',
            ]
        );

        $this->add_control(
            'photo',
            [
                'label' => 'Photo',
                'type' => \Elementor\Controls_Manager::MEDIA,
            ]
        );

        $this->add_control(
            'linkedin',
            [
                'label' => 'LinkedIn URL',
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => 'https://linkedin.com/in/username',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>

        <div class="tmc-card">
            <div class="tmc-photo">
                <?php if ( $settings['photo']['url'] ) : ?>
                    <img src="<?php echo esc_url( $settings['photo']['url'] ); ?>" alt="<?php echo esc_attr( $settings['name'] ); ?>">
                <?php endif; ?>
            </div>

            <div class="tmc-info">
                <h3><?php echo esc_html( $settings['name'] ); ?></h3>
                <p class="tmc-role"><?php echo esc_html( $settings['role'] ); ?></p>
                <p class="tmc-bio"><?php echo esc_html( $settings['bio'] ); ?></p>

                <?php if ( ! empty( $settings['linkedin']['url'] ) ) : ?>
                    <a href="<?php echo esc_url( $settings['linkedin']['url'] ); ?>" target="_blank" rel="noopener">LinkedIn</a>
                <?php endif; ?>
            </div>
        </div>

        <?php
    }
}
