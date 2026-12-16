<?php
/**
 * The template for Element Button.
 * This is the template that elementor element button, link
 *
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

?>
<div class="wdk-element" id="wdk_el_<?php echo esc_html($id_element);?>">
    <?php
        $link_url = wmvc_show_data('link_url', $settings, '', TRUE, TRUE);
        $link_text = wmvc_show_data('link_text', $settings, '', TRUE, TRUE);
        $link_id = wmvc_show_data('link_id', $settings, '', TRUE, TRUE);
        $link_in_new_tab = wmvc_show_data('link_in_new_tab', $settings, '', TRUE, TRUE);
        $link_icon_position = wmvc_show_data('link_icon_position', $settings, '', TRUE, TRUE);
    ?>
    <a href="<?php echo esc_url(do_shortcode($link_url));?>" id="<?php echo esc_attr($link_id);?>" class="wdk-element-button" <?php if($link_in_new_tab == 'true'):?> target="_blank"<?php endif;?>>
        <?php if($link_icon_position == 'left') :?>
            <?php \Elementor\Icons_Manager::render_icon( $settings['link_icon'], [ 'aria-hidden' => 'true' ] ); ?>
        <?php endif;?>
        <?php echo esc_html(do_shortcode($link_text));?>
        <?php if($link_icon_position == 'right') :?>
            <?php \Elementor\Icons_Manager::render_icon( $settings['link_icon'], [ 'aria-hidden' => 'true' ] ); ?>
        <?php endif;?>
    </a>
</div>