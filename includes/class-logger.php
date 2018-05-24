<?php

if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('CWG_Instock_Logger')) {

    class CWG_Instock_Logger {

        public function __construct($status, $message) {
            $this->status = $status;
            $this->message = $message;
        }

        private function context_name() {
            $context_name = array('source' => CWGINSTOCK_DIRNAME);
            return $context_name;
        }

        public function format_message() {
            $arr = explode(" ", $this->message);
            foreach ($arr as $key => $val) {
                if (preg_match("/^[a-z0-9_\+-]+(\.[a-z0-9_\+-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*\.([a-z]{2,4})$/", $val)) {
                    $arr_email = explode("@", $val);
                    $arr_email[0] = "XXXX";
                    $val_new = implode("@", $arr_email);
                    $arr[$key] = $val_new;
                }
            }
            $new_msg = implode(" ", $arr);
            return $new_msg;
        }

        public function message() {
            return $this->format_message();
        }

        public function logger() {
            return wc_get_logger();
        }

        public function record_log() {
            $logger = $this->logger();
            switch ($this->status) {
                case 'debug':
                    $logger->debug($this->message(), $this->context_name());
                    break;
                case 'info':
                    $logger->info($this->message(), $this->context_name());
                    break;
                case 'notice':
                    $logger->notice($this->message(), $this->context_name());
                    break;
                case 'warning':
                    $logger->warning($this->message(), $this->context_name());
                    break;
                case 'error':
                    $logger->error($this->message(), $this->context_name());
                    break;
                case 'critical':
                    $logger->critical($this->message(), $this->context_name());
                    break;
                case 'alert':
                    $logger->alert($this->message(), $this->context_name());
                    break;
                case 'emergency':
                    $logger->emergency($this->message(), $this->context_name());
                    break;
                default:
                    $logger->log($this->status, $this->message(), $this->context_name());
                    break;
            }
        }

    }

}
