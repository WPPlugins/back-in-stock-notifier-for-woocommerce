<?php

if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('CWG_Instock_Ajax')) {

    class CWG_Instock_Ajax {

        public function __construct() {
            add_action('wp_ajax_cwginstock_product_subscribe', array($this, 'ajax_subscription'));
            add_action('wp_ajax_nopriv_cwginstock_product_subscribe', array($this, 'ajax_subscription'));
            add_action('cwginstock_ajax_data', array($this, 'perform_action_on_ajax_data'));
            add_action('cwginstock_after_insert_subscriber', array($this, 'perform_action_after_insertion'), 10, 2);
        }

        public function ajax_subscription() {
            if (isset($_POST)) {
                $obj = new CWG_Instock_API();
                $post_data = $obj->post_data_validation($_POST);
                $product_id = $post_data['product_id'];
                check_ajax_referer('codewoogeek-product_id-' . $product_id, 'security');
                //for success
                do_action('cwginstock_ajax_data', $post_data);
                $get_option = get_option('cwginstocksettings');
                $success_msg = __('You have successfully subscribed, we will inform you when this product back in stock', 'cwginstocknotifier');
                $success = isset($get_option['success_subscription']) && $get_option['success_subscription'] ? $get_option['success_subscription'] : $success_msg;
                echo "<div class='cwginstocksuccess' style='color:green;'>$success</div>";
            }
            die();
        }

        public function perform_action_on_ajax_data($post_data) {
            $get_email = $post_data['user_email'];
            $get_user_id = $post_data['user_id'];
            $product_id = $post_data['product_id'];
            $variation_id = $post_data['variation_id'];

            $obj = new CWG_Instock_API($product_id, $variation_id, $get_email, $get_user_id);

            $check_is_already_subscribed = $obj->is_already_subscribed();

            if (!$check_is_already_subscribed) {
                $id = $obj->insert_subscriber();
                if ($id) {
                    $obj->insert_data($id);
                    $get_count = $obj->get_subscribers_count($product_id, 'cwg_subscribed');
                    update_post_meta($product_id, 'cwg_total_subscribers', $get_count);
                    do_action('cwginstock_after_insert_subscriber', $id, $post_data);
                    //logger
                    $logger = new CWG_Instock_Logger('success', "Subscriber #$get_email successfully subscribed - #$id");
                    $logger->record_log();
                }
            } else {
                $get_option = get_option('cwginstocksettings');
                $already_sub_msg = __('Seems like you have already subscribed to this product', 'cwginstocknotifier');
                $error = isset($get_option['already_subscribed']) && $get_option['already_subscribed'] ? $get_option['already_subscribed'] : $already_sub_msg;
                echo "<div class='cwginstockerror' style='color:red;'>$error</div>";
                die();
            }
        }

        // perform some action after insertion of subscriber

        public function perform_action_after_insertion($id, $post_data) {
            // send mail
            // settings data
            $option = get_option('cwginstocksettings');
            $is_enabled = $option['enable_success_sub_mail'];
            $get_email = $post_data['user_email'];
            if ($is_enabled == '1' || $is_enabled == 1) {
                $mailer = new CWG_Trigger_Subscribe_Mail($id);
                $mailer->send();
                $logger = new CWG_Instock_Logger('success', "Mail sent to #$get_email for successful subscription - #$id");
                $logger->record_log();
            }
        }

    }

    new CWG_Instock_Ajax();
}