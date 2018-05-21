<?php
if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('CWG_Instock_Notifier_Product')) {

    class CWG_Instock_Notifier_Product {

        public function __construct() {
            add_action('woocommerce_simple_add_to_cart', array($this, 'display_in_simple_product'), 31);
            add_action('woocommerce_grouped_add_to_cart', array($this, 'display_in_simple_product'), 32);
            add_filter('woocommerce_available_variation', array($this, 'display_in_variation'), 10, 3);
        }

        public function display_in_simple_product() {
            global $product;
            echo $this->display_subscribe_box($product);
        }

        public function display_subscribe_box($product, $variation = array()) {
            if (!$variation && !$product->is_in_stock()) {
                return $this->html_subscribe_form($product);
            } elseif ($variation && !$variation->is_in_stock()) {
                return $this->html_subscribe_form($product, $variation);
            }
        }

        public function html_subscribe_form($product, $variation = array()) {
            $get_option = get_option('cwginstocksettings');
            $check_visibility = isset($get_option['hide_form_guests']) && $get_option['hide_form_guests'] != '' && !is_user_logged_in() ? false : true;
            if ($check_visibility) {
                wp_enqueue_script('jquery');
                wp_enqueue_script('cwginstock_jquery_blockui');
                wp_enqueue_style('cwginstock_frontend_css');
                wp_enqueue_style('cwginstock_bootstrap');
                wp_enqueue_script('cwginstock_bootstrap_js');
                //wp_enqueue_script('cwginstock_jquery_validation');
                do_action('cwg_instock_before_subscribe_form');
                $product_id = $product->get_id();
                if ($variation) {
                    $variation_id = $variation->get_id();
                } else {
                    $variation_id = 0;
                }

                $get_empty_msg = isset($get_option['empty_error_message']) && $get_option['empty_error_message'] != '' ? $get_option['empty_error_message'] : __('Email Address cannot be empty', 'cwginstocknotifier');
                $invalid_msg = isset($get_option['invalid_email_error']) && $get_option['invalid_email_error'] != '' ? $get_option['invalid_email_error'] : __('Please Enter Valid Email Address', 'cwginstocknotifier');
                $translation_array = apply_filters('cwginstock_localization_array', array(
                    'ajax_url' => admin_url('admin-ajax.php'),
                    'product_id' => $product_id,
                    'variation_id' => $variation_id,
                    'user_id' => get_current_user_id(),
                    'security' => wp_create_nonce('product_id-' . $product_id),
                    'security_error' => __("Something went wrong, please try after sometime", 'cwginstocknotifier'),
                    'empty_email' => $get_empty_msg,
                    'invalid_email' => $invalid_msg,
                ));
                wp_localize_script('cwginstock_js', 'cwginstock', $translation_array);
                wp_enqueue_script('cwginstock_js');
                ob_start();
                $placeholder = isset($get_option['form_placeholder']) && $get_option['form_placeholder'] != '' ? $get_option['form_placeholder'] : __('Your Email Address', 'cwginstocknotifier');
                $button_label = isset($get_option['button_label']) && $get_option['button_label'] != '' ? $get_option['button_label'] : __('Subscribe Now', 'cwginstocknotifier');
                $instock_api = new CWG_Instock_API();

                $email = is_user_logged_in() ? $instock_api->get_user_email(get_current_user_id()) : '';
                ?>
                <section class="cwginstock-subscribe-form">
                    <div class="panel panel-primary cwginstock-panel-primary">
                        <div class="panel-heading cwginstock-panel-heading">
                            <h4 style="text-align: center;">
                                <?php
                                $form_title = esc_html__('Email when stock available', 'cwginstocksettings');
                                echo isset($get_option['form_title']) && $get_option['form_title'] != '' ? $get_option['form_title'] : $form_title;
                                ?>
                            </h4>
                        </div>
                        <div class="panel-body cwginstock-panel-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="col-md-12">
                                        <div class="form-group center-block">
                                            <input type="email" style="width:100%; text-align:center;" class="cwgstock_email" name="cwgstock_email" placeholder="<?php echo $placeholder; ?>" value="<?php echo $email; ?>" />
                                        </div>
                                        <?php do_action('cwg_instock_after_email_field', $product_id, $variation_id); ?>
                                        <div class="form-group center-block" style="text-align:center;">
                                            <input type="submit" style="width:100%; padding-top:5px; background:skyblue; color:white;" name="cwgstock_submit" class="cwgstock_button" value="<?php echo $button_label; ?>"/>
                                        </div>

                                        <div class="cwgstock_output"></div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <?php
                return ob_get_clean();
            } else {
                return '';
            }
        }

        public function display_in_variation($atts, $product, $variation) {
            $get_stock = $atts['availability_html'];
            $atts['availability_html'] = $get_stock . $this->display_subscribe_box($product, $variation);
            return $atts;
        }

    }

    new CWG_Instock_Notifier_Product();
}