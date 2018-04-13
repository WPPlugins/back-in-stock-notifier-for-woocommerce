"use strict";

var ajaxurl = cwginstock.ajax_url;
var product_id = cwginstock.product_id;
var variation_id = cwginstock.variation_id;
var security = cwginstock.security;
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
        jQuery(document).ajaxStart(jQuery.blockUI({message: null})).ajaxStop(jQuery.unblockUI);
        var email_id = jQuery('.cwgstock_email').val();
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
            var data = {
                action: 'cwginstock_product_subscribe',
                product_id: product_id,
                variation_id: variation_id,
                user_email: email_id,
                user_id: userid,
                security: security,
                dataobj: cwginstock,
            };

            jQuery.ajax({
                type: "post",
                url: ajaxurl,
                data: data,
                success: function (msg) {
                    jQuery('.cwgstock_output').fadeIn(2000);
                    jQuery('.cwgstock_output').html(msg);

                },
                error: function (request, status, error) {
                    if (request.responseText === '-1' || request.responseText === -1) {
                        jQuery('.cwgstock_output').fadeIn(2000);
                        jQuery('.cwgstock_output').html("<div class='cwginstockerror' style='color:red;'>" + security_error + "</div>");

                    }
                }
            });
        }
        return false;
    });
});


