<?php
if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('CWG_Instock_Troubleshoot')) {

    class CWG_Instock_Troubleshoot {

        public function __construct() {
            add_action('cwginstock_register_settings', array($this, 'add_settings_field'), 999);
        }

        public function add_settings_field() {
            add_settings_section('cwginstock_section_troubleshoot', __('Troubleshoot Settings (Experimental)', 'back-in-stock-notifier-for-woocommerce'), array($this, 'troubleshoot_settings_heading'), 'cwginstocknotifier_settings');
            add_settings_field('cwg_instock_subscriptionform_submission', __('Frontend Subscribe Form Submission via', 'back-in-stock-notifier-for-woocommerce'), array($this, 'submit_subscriptionform_via'), 'cwginstocknotifier_settings', 'cwginstock_section_troubleshoot');
            add_settings_field('cwg_instock_enable_troubleshoot', __('Enable if Subscribe Form Layout Problem/Input Field Overlap', 'back-in-stock-notifier-for-woocommerce'), array($this, 'enable_troubleshoot'), 'cwginstocknotifier_settings', 'cwginstock_section_troubleshoot');
            add_settings_field('cwg_instock_enable_button_troubleshoot', __('Additional Class Name for Subscribe Button(seperated by commas)', 'back-in-stock-notifier-for-woocommerce'), array($this, 'enable_button_for_class'), 'cwginstocknotifier_settings', 'cwginstock_section_troubleshoot');
        }

        public function troubleshoot_settings_heading() {
            $troubleshoot_heading = __("If frontend Subscribe Form layout breaks/input field overlap? then enable below checkbox option to troubleshoot this issue. If it is not work out then please open a support ticket with us https://codewoogeek.online", 'back-in-stock-notifier-for-woocommerce');
            echo $troubleshoot_heading;
        }

        public function submit_subscriptionform_via() {
            $options = get_option('cwginstocksettings');
            ?>
            <select name="cwginstocksettings[ajax_submission_via]">
                <option value="wordpress_ajax_default" <?php echo isset($options['ajax_submission_via']) && $options['ajax_submission_via'] == 'wordpress_ajax_default' ? "selected=selected" : ""; ?>><?php _e('Wordpress AJAX(default)', 'back-in-stock-notifier-for-woocommerce'); ?></option>
                <option value="wordpress_rest_api_route" <?php echo isset($options['ajax_submission_via']) && $options['ajax_submission_via'] == 'wordpress_rest_api_route' ? "selected=selected" : ""; ?>><?php _e('Wordpress REST API Route', 'back-in-stock-notifier-for-woocommerce'); ?></option>
            </select>
            <?php
        }

        public function enable_troubleshoot() {
            $options = get_option('cwginstocksettings');
            ?>
            <input type='checkbox' name='cwginstocksettings[enable_troubleshoot]' <?php isset($options['enable_troubleshoot']) ? checked($options['enable_troubleshoot'], 1) : ''; ?> value="1"/>
            <p><i><?php _e("Select this option only if the subscribe form layout breaks in frontend(experimental)", 'back-in-stock-notifier-for-woocommerce'); ?></i></p>
            <?php
        }

        public function enable_button_for_class() {
            $options = get_option('cwginstocksettings');
            ?>
            <textarea rows='15' cols='50' name='cwginstocksettings[btn_class]'><?php echo isset($options['btn_class']) ? $options['btn_class'] : ''; ?></textarea>
            <?php
        }

    }

    new CWG_Instock_Troubleshoot();
}