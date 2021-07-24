<section class="cwginstock-subscribe-form <?php echo $variation_class; ?>">
    <div class="panel panel-primary cwginstock-panel-primary">
        <div class="panel-heading cwginstock-panel-heading">
            <h4 style="text-align: center;">
                <?php
                $form_title = esc_html__('Email when stock available', 'back-in-stock-notifier-for-woocommerce');
                echo isset($get_option['form_title']) && $get_option['form_title'] != '' ? $instock_api->sanitize_text_field($get_option['form_title']) : $form_title;
                ?>
            </h4>
        </div>
        <div class="panel-body cwginstock-panel-body">
            <?php
            if (!isset($get_option['enable_troubleshoot']) || $get_option['enable_troubleshoot'] != '1') {
                ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-12">
                        <?php } ?>
                        <div class="form-group center-block">
                            <?php if ($name_field_visibility) { ?>
                                <input type="text" style="width:100%; text-align:center;" class="cwgstock_name" name="cwgstock_name" placeholder="<?php echo $instock_api->sanitize_text_field($name_placeholder); ?>" value="<?php echo $subscriber_name; ?>" /><br><br>
                            <?php } ?>
                            <input type="email" style="width:100%; text-align:center;" class="cwgstock_email" name="cwgstock_email" placeholder="<?php echo $instock_api->sanitize_text_field($placeholder); ?>" value="<?php echo $email; ?>" />
                        </div>
                        <?php do_action('cwg_instock_after_email_field', $product_id, $variation_id); ?>
                        <input type="hidden" class="cwg-product-id" name="cwg-product-id" value="<?php echo $product_id; ?>"/>
                        <input type="hidden" class="cwg-variation-id" name="cwg-variation-id" value="<?php echo $variation_id; ?>"/>
                        <input type="hidden" class="cwg-security" name="cwg-security" value="<?php echo $security; ?>"/>
                        <div class="form-group center-block" style="text-align:center;">
                            <?php $additional_class_name = isset($get_option['btn_class']) && $get_option['btn_class'] != '' ? str_replace(',', ' ', $get_option['btn_class']) : ''; ?>
                            <input type="submit" name="cwgstock_submit" class="cwgstock_button <?php echo $additional_class_name; ?>" <?php echo apply_filters('cwgstock_submit_attr', '', $product_id, $variation_id); ?> value="<?php echo $instock_api->sanitize_text_field($button_label); ?>"/>
                        </div>

                        <div class="cwgstock_output"></div>
                        <?php
                        if (!isset($get_option['enable_troubleshoot']) || $get_option['enable_troubleshoot'] != '1') {
                            ?>
                        </div>
                    </div>
                </div>
            <?php } ?>              
            <!-- End ROW -->
        </div>
    </div>
</section>