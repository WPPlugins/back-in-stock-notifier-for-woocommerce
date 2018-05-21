<?php

if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('CWG_Instock_Mailer')) {

    class CWG_Instock_Mailer {

        public function __construct($user_email = '', $subject = '', $message = '') {
            $this->user_email = $user_email;
            $this->subject = $subject;
            $this->message = $message;
        }

        public function from_email() {
            $admin_email = get_bloginfo('admin_email');
            return apply_filters('cwginstock_from_email', get_option('woocommerce_email_from_address', $admin_email));
        }

        public function from_name() {
            $from_name = get_bloginfo('name');
            return apply_filters('cwginstock_from_name', get_option('woocommerce_email_from_name', $from_name));
        }

        public function send_mail() {
            $to = $this->user_email;
            $subject = $this->subject;
            $body = $this->message;

            $from_name = $this->from_name();
            $from_email = $this->from_email();

            $headers[] = "From: $from_name<$from_email>";
            $headers[] = "Content-Type: text/html; charset=UTF-8";


            return wp_mail($to, $subject, $body, $headers);
        }

    }

}