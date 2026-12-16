<?php
/**
 * The template for Search field BOOKINGS_DATE.
 *
 * This is the template that field layout for search form
 *
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>

<?php
$field_id =(int) wmvc_show_data('idfield',$field_data, '', TRUE, TRUE);
$field_key = 'field_'.$field_id;
$field_attr_id = 'wdk_field_'.$field_id;
$placeholder = esc_html(wmvc_show_data('field_label', $field_data, '', TRUE, TRUE));
$field_value = '';
// Dynamic field values are registered in the translation catalog separately.
// phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText
$placeholder = esc_html__($placeholder,'wpdirectorykit');
$query_type = wmvc_show_data('query_type', $field_data, '', TRUE, TRUE);

if(isset($predefinedfields_query) && !empty($predefinedfields_query[$field_key])) {
    $field_value = sanitize_text_field($predefinedfields_query[$field_key]);
}

if(isset($_GET[$field_key])) {
    $field_value = wdk_sanitize_request_numeric($_GET[$field_key]);
}

$suffix = '';
$prefix = '';
$prefix = apply_filters( 'wpdirectorykit/listing/field/prefix', wmvc_show_data('prefix',$field_data, '', TRUE, TRUE), $field_id);
$suffix = apply_filters( 'wpdirectorykit/listing/field/suffix',wmvc_show_data('suffix',$field_data, '', TRUE, TRUE), $field_id);

if(!empty($prefix)) {
    $prefix = ' ('.$prefix.')';
}

if(!empty($suffix)) {
    $suffix = ' ('.$suffix.')';
}

wdk_search_fields_toggle();

wp_enqueue_script( 'ion.range-slider' );
wp_enqueue_style('ion.range-slider');
wp_enqueue_style('wdk-slider-range');
wp_enqueue_script('wdk-slider-range');

$min_value = 0;
$max_value = 250000;

if(wmvc_show_data('value_min', $field_data, false)) {
    $min_value = intval(wmvc_show_data('value_min', $field_data, false));
}

if(wmvc_show_data('value_max', $field_data, false)) {
    $max_value = intval(wmvc_show_data('value_max', $field_data, false));
} else {
    /* if not defined max value, try get from db */
    global $Winter_MVC_WDK;
    $Winter_MVC_WDK->load_helper('listing');
    $Winter_MVC_WDK->model('listing_m');
    
    $Winter_MVC_WDK->db->order_by('field_'.$field_id.'_'.esc_html(wdk_field_option($field_id, 'field_type', '')).' DESC');
    $Winter_MVC_WDK->db->limit(1);
    $listings = $Winter_MVC_WDK->listing_m->get();
    $listing = !empty($listings) ? current($listings) : FALSE;
    
    if($listing) {
        $max_value = wdk_field_value($field_id, $listing);
    }
}

?>

<div class="wdk-field wdk-col wdk-slider-range-col wdk_search_<?php echo esc_attr($field_key);?> <?php if($query_type == 'min_max'):?>min_max_wdk-field<?php endif;?>  <?php echo esc_attr(wmvc_show_data('field_type', $field_data)); ?> <?php echo esc_attr(wmvc_show_data('class', $field_data)); ?> 
    wdk_field_id_<?php echo esc_attr($field_id);?>">
    <label class="wdk-field-label"><?php echo esc_html(wmvc_show_data('field_label', $field_data)); ?></label>
    <div class="wdk-field-group">
        <div class="wdk-slider-range-field">
                <div class="hidden config-range"
                data-min="<?php echo esc_attr($min_value);?>"
                data-max="<?php echo esc_attr($max_value);?>"
                data-sufix="<?php echo esc_attr($suffix);?>"
                data-prefix="<?php echo esc_attr($prefix);?>"
                data-infinity="false"
                data-predifinedMin="<?php echo wdk_esc_attr_noshortcode(isset($_GET[$field_key.'_min']) ? wdk_sanitize_request_numeric($_GET[$field_key.'_min']) : ''); ?>"
                data-predifinedMax="<?php echo wdk_esc_attr_noshortcode(isset($_GET[$field_key.'_max']) ? wdk_sanitize_request_numeric($_GET[$field_key.'_max']) : ''); ?>"
            >
            </div>
            <input type="text" class="wdk-slider-range-input" name="skip_field_<?php echo esc_attr($field_key); ?>" value="" />
            <input id="<?php echo esc_attr($field_attr_id.'_min'); ?>" name="<?php echo esc_attr($field_key.'_min'); ?>" type="text" class="value-min wdk-hidden" value="<?php echo wdk_esc_attr_noshortcode(isset($_GET[$field_key.'_min']) ? wdk_sanitize_request_numeric($_GET[$field_key.'_min']) : ''); ?>" />
            <input id="<?php echo esc_attr($field_attr_id.'_max'); ?>" name="<?php echo esc_attr($field_key.'_max'); ?>" type="text" class="value-max wdk-hidden" value="<?php echo wdk_esc_attr_noshortcode(isset($_GET[$field_key.'_max']) ? wdk_sanitize_request_numeric($_GET[$field_key.'_max']) : ''); ?>" />
        </div>
    </div>
</div>
