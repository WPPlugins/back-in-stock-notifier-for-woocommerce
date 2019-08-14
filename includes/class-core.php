<?php

if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('CWG_Instock_Core')) {

    class CWG_Instock_Core {

        protected $process_mail;

        public function __construct() {
            add_action('plugins_loaded', array($this, 'initialize'));
            add_action('woocommerce_product_set_stock_status', array($this, 'action_based_on_stock_status'), 999, 3);
            add_action('woocommerce_variation_set_stock_status', array($this, 'action_based_on_stock_status'), 999, 3);
            add_action('cwginstock_trigger_status', array($this, 'trigger_instock_status'), 999, 3);
            add_action('cwg_instock_mail_send_as_copy', array($this, 'send_subscription_copy_to_recipients'), 10, 4);
        }

        public function initialize() {
            $this->process_mail = new CWG_Instock_Mail_Process();
        }

        public function action_based_on_stock_status($id, $stockstatus, $obj = '') {

            if ($stockstatus == 'instock') {
                do_action('cwginstock_trigger_status', $id, $stockstatus, $obj);
            }
        }

        public function trigger_instock_status($id, $stockstatus, $obj) {
            //perform action or trigger dispatch process
            if (!$obj) {
                $obj = wc_get_product($id);
            }

            if ($obj->is_type('variation') || $obj->is_type('variable')) {
                $main_obj = $obj->is_type('variable') ? new CWG_Instock_API($id, 0) : new CWG_Instock_API(0, $id, '', 0);
                $get_posts = apply_filters('cwginstock_trigger_status_variation', $main_obj->get_list_of_subscribers(), $id);

                if (is_array($get_posts) && !empty($get_posts)) {
                    foreach ($get_posts as $each_id) {
                        $this->process_mail->push_to_queue($each_id);
                        $logger = new CWG_Instock_Logger('info', "Subscribed Stock $each_id Found for Variation $id");
                        $logger->record_log();
                    }
                    $this->process_mail->save()->dispatch();
                    $total = count($get_posts);
                    $logger = new CWG_Instock_Logger('info', "Variation $id Instock Background Process started - Total: $total");
                    $logger->record_log();
                }
            } else {
                //for simple
                $main_obj = new CWG_Instock_API($id, 0);
                $get_posts = apply_filters('cwginstock_trigger_status_product', $main_obj->get_list_of_subscribers(), $id);
                if (is_array($get_posts) && !empty($get_posts)) {
                    foreach ($get_posts as $each_id) {
                        $this->process_mail->push_to_queue($each_id);
                    }
                    $this->process_mail->save()->dispatch();
                    $total = count($get_posts);
                    $logger = new CWG_Instock_Logger('info', "Instock Background Process started - Total: $total");
                    $logger->record_log();
                }
            }
        }

        public function send_subscription_copy_to_recipients($to, $subject, $message, $headers) {
            $get_option = get_option('cwginstocksettings');
            $check_copy_enabled = isset($get_option['enable_copy_subscription']) && $get_option['enable_copy_subscription'] == '1' ? true : false;
            if ($check_copy_enabled) {
                $get_recipients = isset($get_option['subscription_copy_recipients']) && !empty($get_option['subscription_copy_recipients']) ? $get_option['subscription_copy_recipients'] : false;
                if ($get_recipients) {
                    $explode_data = explode(',', $get_recipients);
                    if (is_array($explode_data) && !empty($explode_data)) {
                        foreach ($explode_data as $each_mail) {
                            $mailer = WC()->mailer();
                            $sendmail = $mailer->send($each_mail, $subject, $message, $headers);
                        }
                    }
                }
            }
        }

    }

    new CWG_Instock_Core();
}