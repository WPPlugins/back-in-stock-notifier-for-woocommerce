"use strict";

var ajaxurl = cwginstock.ajax_url;
var security_error = cwginstock.security_error;
var userid = cwginstock.user_id;
var emptyemail = cwginstock.empty_email;
var invalidemail = cwginstock.invalid_email;


function cwginstock_isEmail(email) {
    var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
    return regex.test(email);
}

jQuery(function () {
    jQuery(document).on('click', '.cwgstock_button', function () {
        var email_id = jQuery('.cwgstock_email').val();
        var product_id = jQuery('.cwg-product-id').val();
        var var_id = jQuery('.cwg-variation-id').val();
        var security = jQuery('.cwg-security').val();

        if (email_id == '') {
            jQuery('.cwgstock_output').fadeIn();
            jQuery('.cwgstock_output').html("<div class='cwginstockerror' style='color:red;'>" + emptyemail + "</div>");
            return false;
        } else {
            //check is valid email
            if (!cwginstock_isEmail(email_id)) {
                jQuery('.cwgstock_output').fadeIn();
                jQuery('.cwgstock_output').html("<div class='cwginstockerror' style='color:red;'>" + invalidemail + "</div>");
                return false;
            }

            // jQuery(document).ajaxStart().ajaxStop(jQuery.unblockUI);
            var data = {
                action: 'cwginstock_product_subscribe',
                product_id: product_id,
                variation_id: var_id,
                user_email: email_id,
                user_id: userid,
                security: security,
                dataobj: cwginstock,
            };
            //jQuery.blockUI({message: null});
            jQuery('.cwginstock-subscribe-form').block({message: null});
            jQuery.ajax({
                type: "post",
                url: ajaxurl,
                data: data,
                success: function (msg) {
                    jQuery('.cwgstock_output').fadeIn(2000);
                    jQuery('.cwgstock_output').html(msg);
                    //jQuery.unblockUI();
                    jQuery('.cwginstock-subscribe-form').unblock();
                },
                error: function (request, status, error) {
                    if (request.responseText === '-1' || request.responseText === -1) {
                        jQuery('.cwgstock_output').fadeIn(2000);
                        jQuery('.cwgstock_output').html("<div class='cwginstockerror' style='color:red;'>" + security_error + "</div>");
                    }
                    //jQuery.unblockUI();
                    jQuery('.cwginstock-subscribe-form').unblock();
                }
            });
        }
        return false;
    });
});


