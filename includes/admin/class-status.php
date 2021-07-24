<?php
if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('CWG_Instock_Status')) {

    class CWG_Instock_Status {

        public function __construct() {
            add_action('admin_menu', array($this, 'add_settings_menu'));
            add_action('wp_ajax_cwginstock_test_email', array($this, 'test_email_callback'));
        }

        public function add_settings_menu() {
            add_submenu_page('edit.php?post_type=cwginstocknotifier', __('Staus', 'back-in-stock-notifier-for-wooscommerce'), __('Status', 'back-in-stock-notifier-for-wooscommerce'), 'manage_woocommerce', 'cwg-instock-status', array($this, 'manage_settings'));
        }

        public function manage_settings() {
            ?>
            <h1>PLUGIN STATUS</h1>
            <hr>
            <h2>CRON STATUS</h2><hr>
            <table class="form-table">
                <tbody>
                    <tr><th scope="row">Cron Status</th>
                        <td>
                            <?php
                            if (defined("DISABLE_WP_CRON") && DISABLE_WP_CRON) {
                                $message = "WP_CRON was disabled";
                                $status_code = 0;
                            } else {
                                $message = "WP_CRON ACTIVE";
                                $status_code = 1;
                            }
                            ?>

                            <p class="cwginstock_status_<?php echo $status_code; ?>"><?php echo $message; ?></p>
                        </td>
                    </tr>
                </tbody>
            </table>

            <h2>Settings Configuration</h2>
            <hr>
            <table class="form-table">
                <tbody>
                    <?php
                    $option = get_option('cwginstocksettings');

                    $settings_information = array(
                        'checkbox' =>
                        array(
                            'enable_success_sub_mail' =>
                            array(
                                '1' => __('Success Subscription Mail::Enabled', 'back-in-stock-notfier-for-woocommerce'),
                                '0' => __('Success Subscription Mail::Disabled', 'back-in-stock-notifier-for-woocommerce')),
                            'enable_instock_mail' =>
                            array(
                                '1' => __('Back In Stock Email::Enabled', 'back-in-stock-notfier-for-woocommerce'),
                                '0' => __('Back in Stock Email::Disabled', 'back-in-stock-notifier-for-woocommerce'))
                        ),
                        'inputfield' =>
                        array(
                            'success_sub_subject' =>
                            array(
                                '0' => __('Success Subscription Email Subject::missing', 'back-in-stock-notifier-for-woocommerce'),
                                '1' => __('Success Subscription Email Subject::present', 'back-in-stock-notifier-for-woocommerce'),
                            ),
                            'success_sub_message' =>
                            array(
                                '0' => __('Success Subscription Email Message::missing', 'back-in-stock-notifier-for-woocommerce'),
                                '1' => __('Success Subscription Email Message::present', 'back-in-stock-notifier-for-woocommerce'),
                            ),
                            'instock_mail_subject' =>
                            array(
                                '0' => __('Back In stock Email Subject::missing', 'back-in-stock-notifier-for-woocommerce'),
                                '1' => __('Back In Stock Email Subject::present', 'back-in-stock-notifier-for-woocommerce'),
                            ),
                            'instock_mail_message' =>
                            array(
                                '0' => __('Back In Stock Email Message::missing', 'back-in-stock-notifier-for-woocommerce'),
                                '1' => __('Back In Stock Email Message::present', 'back-in-stock-notifier-for-woocommerce'),
                            ),
                        ),
                    );

                    if (is_array($settings_information) && !empty($settings_information)) {
                        foreach ($settings_information as $key => $value) {
                            if (is_array($value) && !empty($value)) {
                                foreach ($value as $checkbox_key => $checkbox_data) {
                                    $is_enabled = $key == 'checkbox' ? (isset($option[$checkbox_key]) ? $option[$checkbox_key] : 0) : (isset($option[$checkbox_key]) && $option[$checkbox_key] ? 1 : 0);
                                    if (isset($checkbox_data[$is_enabled])) {
                                        $split_by_colon = explode('::', $checkbox_data[$is_enabled]);
                                        $heading = $split_by_colon[0];
                                        $status_info = $split_by_colon[1];
                                        ?>
                                        <tr><th scope="row"><?php echo $heading; ?></th><td class="cwginstock_status_<?php echo $is_enabled; ?>"><?php echo strtoupper($status_info); ?></td></tr>
                                        <?php
                                    }
                                }
                            }
                        }
                    }
                    ?>
                </tbody>
            </table>
            <h2>EMAIL STATUS</h2><hr>
            <table class="form-table">
                <tbody>
                    <?php
                    $nonce = wp_create_nonce('cwginstock_test_email');
                    wp_enqueue_script('jquery');
                    $saved_info = get_option('cwginstock_test_email_status');
                    $detailed_status_msg = '';
                    $status = '';
                    if ($saved_info && isset($saved_info['status'])) {
                        $status = $saved_info['status'];
                        $status_format = ucwords($status);
                        $last_tested_on = $saved_info['checked_on'];
                        $detailed_status_msg = $status == 'failure' ? __('Email sending Failed, last tested on:', 'back-in-stock-notifier-for-woocommerce') . " $last_tested_on" : __('Email sent successfully, last tested on:', 'back-in-stock-notifier-for-woocommerce') . " $last_tested_on";
                    }
                    ?>
                    <tr><th scope="row">Email Status</th><td>
                            <button id="submitForm" data-security="<?php echo $nonce; ?>" > Test Email</button>
                            <p class="cwginstock_test_email_info <?php echo $status; ?>"><?php echo $detailed_status_msg; ?></p>
                        </td>
                    </tr>
                </tbody>
            </table>


            <h2>ACTIVE ADD-ON(S)</h2><hr>
            <table class="form-table">
                <tbody>
                    <tr>
                        <th scope="row">Active Add-on(s)</th>
                        <td>
                            <?php
                            $active_addons = array(
                                'CWG_Instock_Mailchimp' => "Mailchimp Add-on",
                                'CWG_Instock_Notifier_Custom_CSS' => 'Custom CSS Add-on',
                                'CWG_Instock_Notifier_Unsubscribe' => 'Unsubscribe Add-on',
                                'CWG_Instock_Notifier_WPML' => 'WPML Add-on',
                                'CWG_Doubleopt_in' => 'Double Opt-In Add-on',
                                'CWG_Instock_Notifier_Export_CSV' => 'Export CSV Add-on',
                                'CWG_Instock_Notifier_Ban_Emails' => 'Ban Email Add-on',
                                'CWG_Instock_Notifier_Track_Sales' => 'Track Sales'
                            );

                            if (is_array($active_addons) && !empty($active_addons)) {
                                $i = 1;
                                foreach ($active_addons as $add_on => $add_on_name) {
                                    if (class_exists($add_on)) {
                                        ?>
                                        <p class="cwginstock_status_1"><?php echo $i . ". " . $add_on_name; ?></p>
                                        <?php
                                        $i++;
                                    }
                                }
                            }
                            ?>
                        </td>
                    </tr>

                </tbody>
            </table>

            <?php
        }

        public function test_email_callback() {
            if (isset($_POST)) {
                //nonce validation
                if ($_POST['security']) {

                    if (!wp_verify_nonce($_POST['security'], 'cwginstock_test_email')) {
                        $error = __("Unable to verify details, please try again after some time", 'back-in-stock-notifier-for-woocommerce');
                        wp_send_json_error($error, '401');
                    }
                    $test_obj = new CWG_Instock_Test_Email();
                    $response = $test_obj->send();
                    if (($response)) {

                        //if success
                        $status_detail = array('status' => 'success', 'checked_on' => date('Y-m-d h:i:s'));
                    } else {
                        $status_detail = array('status' => 'failure', 'checked_on' => date('Y-m-d h:i:s'));
                    }
                    update_option('cwginstock_test_email_status', $status_detail);

                    wp_send_json($status_detail);
                } else {
                    _e("Unable to verify details, please try again after some time", 'back-in-stock-notifier-for-woocommerce');
                }

                die();
            }
        }

    }

    new CWG_Instock_Status();
}     

            