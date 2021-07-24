<?php
if (!defined('ABSPATH')) {
    die("exit");
}
if (!class_exists('CWG_Sweetalert_popup')) {

    class CWG_Sweetalert_popup {

        public function __construct() {
            add_filter('cwginstock_display_subscribe_form', array($this, 'hide_subscribe_form_variation'), 10, 3);
            add_action('cwginstock_custom_form', array($this, 'display_custom_button'), 10, 2);
            add_action('wp_ajax_cwg_trigger_popup_ajax', array($this, 'cwg_ajax_verification'));
            add_action('wp_ajax_nopriv_cwg_trigger_popup_ajax', array($this, 'cwg_ajax_verification'));
        }

        public function hide_subscribe_form_variation($bool, $product, $variation) {
            $options = get_option('cwginstocksettings');
            $chosen_mode = isset($options['mode']) && $options['mode'] == '2' ? false : true;
            return $chosen_mode;
        }

        public function display_custom_button($product, $variation) {

            $nonce = wp_create_nonce('cwg_trigger_popup_ajax');
            $get_option = get_option('cwginstocksettings');
            $button_label = isset($get_option['button_label']) && $get_option['button_label'] != '' ? $get_option['button_label'] : __('Subscribe Now', 'back-in-stock-notifier-for-woocommerce');
            $instock_api = new CWG_Instock_API();
            $additional_class_name = isset($get_option['btn_class']) && $get_option['btn_class'] != '' ? str_replace(',', ' ', $get_option['btn_class']) : '';
            ?>
            <input type="submit" data-security="<?php echo $nonce; ?>" data-variation_id="<?php echo $variation ? $variation->get_id() : ''; ?>" data-product_id="<?php echo $product ? $product->get_id() : ''; ?>"  class="cwg_popup_submit <?php echo $additional_class_name; ?>" value="<?php echo $instock_api->sanitize_text_field($button_label); ?>" />
            <?php
        }

        public function cwg_ajax_verification() {
            if ($_POST['security']) {
                if (wp_verify_nonce($_POST['security'], 'cwg_trigger_popup_ajax')) {
                    $product_id = $_POST['product_id'];
                    $variation_id = $_POST['variation_id'];
                    $shortcode = "[cwginstock_subscribe_form product_id='" . $product_id . "' variation_id='" . $variation_id . "']";
                    echo do_shortcode($shortcode);
                } else {
                    _e("Unable to verify details, please try again after some time", 'back-in-stock-notifier-for-woocommerce');
                }
            }
            die();
        }

    }

    $instock_popup = new CWG_Sweetalert_popup();
}
