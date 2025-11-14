<?php $this->load->view('common/header'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css">
<style type="text/css">
[type="radio"]:checked+label:after,
[type="radio"].with-gap:checked+label:after {
    background-color: #f74d40;
}

[type="radio"]:checked+label:after,
[type="radio"].with-gap:checked+label:before,
[type="radio"].with-gap:checked+label:after {
    border: 2px solid #ccc;
}

.chec-out-pay [type="radio"]+label:before,
[type="radio"]+label:after {
    top: 24px;
}

[type="radio"]:not(:checked)+label,
[type="radio"]:checked+label {
    padding-left: 0px;
    font-size: 1.5rem;
}

.chec-out-pay label {
    margin-right: 25px;
}

.chec-out-pay {
    padding: 30px 10px 30px 10px;
    border: none;
    text-align: left;
}

.payment-type,
.payment-type:hover {
    background: transparent !important;
    color: #000;
}

.payment-type-wrapper a:not(.payment-type):hover {
    background: #f74d40 !important;
    color: #fff;
}

.payment-type-wrapper {
    margin-top: 20px;
}

.list-page-enq {
    background: rgba(0, 0, 0, 0) url("<?php echo base_url();?>assets/images/login_cover.jpg") no-repeat scroll 0 0 / cover;
}

.validation-error-label {
    color: red !important;
    margin-top: 3px;
    float: left;
    font-size: 12px;
}

.razorpay-backdrop {
    background: rgba(90, 90, 90, 1) !important;
}

/*#email-error{
		  color: red !important;
		  margin-top: 30px;
		  }*/
.input-field.col.s12 {
    margin-top: 30px;
}

.dropdown-content li {
    background-color: #fff;

}

/*.dropdown-content li.selected {
		     background-color: #b1b1b1;
		     }*/

.dropdown-content li:hover,
.dropdown-content li.active,
.dropdown-content li.selected {
    background-color: #d7d7d7 !important;
}

.required {
    color: #F00;
}

@media screen and (min-width: 480px) {
    .accountDetail {
        left: 65px;
    }
}
</style>
<section class="list-page-enq" style="margin-top:46px">
    <div class="container">
        <div class="row">
            <div class="lpe-com-main">
                <div class="lpe-com lpe-right" style="padding-bottom:150px">
                    <form id="donationForm" action="<?php echo base_url();?>donation/recurringPayment" class="contact-form row form-validate-jquery" method="post" enctype="multipart/form-data">
                        <h3>Donation Form</h3>
                        <div class="row payment-type-wrapper">
                            <div class="col s6">
                                <a href="javascript:void(0)" class="waves-effect waves-light btn-large full-btn">Give Monthly</a>
                            </div>
                            <div class="col s6">
                                <a href="javascript:void(0)" class="waves-effect waves-light btn-large full-btn payment-type">Give One Time</a>
                            </div>
                        </div>
                        <div class="row chec-out-pay-wrapper">
                            <div class="chec-out-pay">
                                <h5>Select Payment Type</h5>
                                <input name="paymentMethod" value="card" type="radio" id="pay1">
                                <label for="pay1">Card</label>
                                <input name="paymentMethod" value="emandate" type="radio" checked="" id="pay2">
                                <label for="pay2">Netbanking</label>
                                <input name="paymentMethod" value="upi" type="radio" id="pay3">
                                <label for="pay3">UPI</label>
                            </div>
                            <div class="input-field col s12 text-left">
                                <input id="amount" name="amount" type="text" class="validate">
                                <label for="amount">Amount <span class="required">*</span></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="input-field col s12">
                                <input id="fullname" name="fullname" type="text" class="validate">
                                <label for="fullname">Full Name <span class="required">*</span></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="input-field col s12">
                                <input id="localaddress" type="text" name="localaddress" class="validate">
                                <label for="localaddress">Local Address <span class="required">*</span></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="input-field col s12">
                                <input id="gfc_name" type="text" name="pancard" class="validate">
                                <label for="gfc_name">Pan Card
                                    <!-- <span class="required">*</span> --></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="input-field col s12">
                                <input id="email" name="email" type="email">
                                <label for="email">Email <span class="required">*</span></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="input-field col s12">
                                <input id="mobileno" name="mobileno" type="text">
                                <label for="mobileno">Mobile <span class="required">*</span></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="input-field col s12">
                                <input id="city" name="city" type="text">
                                <label for="city">City <span class="required">*</span></label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="input-field col s12">
                                <input id="pinCode" name="pinCode" type="text">
                                <label for="pinCode">Pincode <span class="required">*</span></label>
                            </div>
                        </div>
                        <?php
		 						if($causesViewId > 0)
		 						{
		 							?>
                        <input type="hidden" id="donation_name" name="donation_name" value="<?php echo $causesViewId?>">
                        <div class="row" id="cause_category">
                            <div class="input-field col s12">
                                <select name="cat_details[]" multiple="multiple" class="validate" id="catselect">
                                    <option value="" disabled="disabled">Select Category</option>
                                    <?php
		 										if(!empty($cat_array))
		 										{
		 											foreach ($cat_array as $value)
		 												{ ?>
                                    <option value="<?php echo $value?>">
                                        <?php echo $value;?>
                                    </option>
                                    <?php
		 												}
		 											}
		 											?>
                                </select>
                            </div>
                        </div>
                        <?php
		 							}
		 							else
		 							{
		 								?>
                        <input type="hidden" id="donation_name" name="donation_name" value="">
                        <div class="row">
                            <div class="input-field col s12">
                                <select name="donation_details" class="validate" id="drop_down" onchange="get_type(this)">
                                    <option value="">Select Donation Cause</option>
                                    <option value="0">General</option>
                                    <?php
		 											if(!empty($causes))
		 												{?>
                                    <?php foreach ($causes as $value)
		 													{
		 														?>
                                    <option value="<?php echo $value['id']?>">
                                        <?php echo $value['cause_name'];?>
                                    </option>
                                    <?php }
		 												}
		 												?>
                                </select>
                            </div>
                        </div>
                        <div class="row" id="cause_category" style="display: none;">
                            <div class="input-field col s12">
                                <select name="cat_details[]" multiple="multiple" class="validate" id="catselect">
                                </select>
                            </div>
                        </div>
                        <?php
		 								}?>
                        <div class="row">
                            <div class="input-field col s12">
                                <input type="submit" value="Donate" class="waves-effect waves-light btn-large full-btn list-red-btn"> </div>
                        </div>
                    </form>
                    <form name='razorpayform' style="display:none" id="razorpayform" action="<?php echo base_url();?>donation/verify" method="POST">
                        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                        <input type="hidden" name="razorpay_signature" id="razorpay_signature">
                        <input type="hidden" name="razorpay_method" id="razorpay_method">
                        <table border="0">
                            <tr>
                                <td></td>
                                <td><button id="rzp-button1">Register for eMandate</button></td>
                            </tr>
                        </table>
                    </form>
                </div>
                <div class="lpe-com lpe-left accountDetail" style="position: relative;padding:0px;">
                    <h2 style="font-size: 40px;text-align: left;color: #EF6036;">Account Details</h2>
                    <h3>General A/C:</h3><br>
                    <h5>Name - Y4D Foundation<br>
                        Ac. No - 50200015341070<br>
                        Bank - HDFC Bank<br>
                        Branch - Pimple Saudagar, Pune <br>
                        IFSC - HDFC0002524</h5><br /><br />
                    <h3>FCRA A/C:</h3><br>
                    <h5>Name - Y4D Foundation<br>
                        Ac. No - 8612190478<br>
                        Bank - Kotak Mahindra<br>
                        Branch - Pimple Saudagar, Pune <br>
                        IFSC - KKBK0001790</h5>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $this->load->view('common/footer'); ?>
<script type="text/javascript" src="<?php echo base_url();?>assets/js/jquery.validate.min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>assets/admin/js/pnotify.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $('.payment-type-wrapper a').click(function(e) {
        $('.payment-type-wrapper a').addClass('payment-type');
        $(this).removeClass('payment-type');

        if ($(this).text() == 'Give Monthly') {
            $('.chec-out-pay-wrapper').show();
        } else if ($(this).text() == 'Give One Time') {
            $('.chec-out-pay-wrapper').hide();
            $('#amount').val('').removeClass('valid');
            $('label[for="amount"]').removeClass('active');
            $('#pay2').prop("checked", true);
        }
    });

    $('#catselect').material_select();

});

function get_type(element) {
    var cause_id = $(element).val();
    if (cause_id != '' && cause_id > 0) {
        $.ajax({
            url: '<?php echo base_url();?>home/get_catory',
            type: 'POST',
            data: { cause_id: cause_id },
            success: function(result) {
                $('#cause_category').show();
                $('#catselect').html(result);

                $('#catselect').material_select();
            }
        });
    } else {
        $('#cause_category').hide();
    }

}

var validator = $(".form-validate-jquery").validate({
    ignore: 'input[type=hidden], .select2-search__field,#amount:hidden', // ignore hidden fields
    errorClass: 'validation-error-label',
    onfocusout: false,
    errorElement: 'span',
    successClass: 'validation-valid-label',
    highlight: function(element, errorClass) {
        $(element).removeClass(errorClass);
    },
    unhighlight: function(element, errorClass) {
        $(element).removeClass(errorClass);
    },
    // Different components require proper error label placement
    errorPlacement: function(error, element) {
        // Styled checkboxes, radios, bootstrap switch
        if (element.parents('div').hasClass("checker") || element.parents('div').hasClass("choice") || element.parent().hasClass('bootstrap-switch-container')) {
            if (element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
                error.appendTo(element.parent().parent().parent().parent());
            } else {
                error.appendTo(element.parent().parent().parent().parent().parent());
            }
        }
        // Unstyled checkboxes, radios
        else if (element.parents('div').hasClass('checkbox') || element.parents('div').hasClass('radio')) {
            error.appendTo(element.parent().parent().parent());
        }
        // Input with icons and Select2
        else if (element.parents('div').hasClass('has-feedback') || element.hasClass('select2-hidden-accessible')) {
            error.appendTo(element.parent());
        }
        // Inline checkboxes, radios
        else if (element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
            error.appendTo(element.parent().parent());
        }
        // Input group, styled file input
        else if (element.parent().hasClass('uploader') || element.parents().hasClass('input-group')) {
            error.appendTo(element.parent().parent());
        } else {
            error.insertAfter(element);
        }
    },
    validClass: "validation-valid-label",
    success: function(label) {},

    rules: {
        amount: {
            required: true,
            number: true,
            min: 500
        },
        fullname: {
            required: true
        },
        localaddress: {
            required: true
        },
        pinCode: {
            required: true
        },
        city: {
            required: true
        },
        email: {
            required: true,
            email: true
        },
        mobileno: {
            required: true
        },
        donation_details: {
            required: true
        }

    },
    messages: {
        amount: {
            required: "Amount is required",
            number: "Amount is invalid",
            min: "It is financially unviable for us to process transactions which are less than Rs 500"
        },
        fullname: {
            required: "Fullname is required",
        },
        localaddress: {
            required: "Local address is required",
        },
        city: {
            required: "City is required",
        },
        pinCode: {
            required: "Pincode is required",
        },
        email: {
            required: "Email is required",
            email: "Enter valid email",
        },
        mobileno: {
            required: "Mobile number is required",
        },
        donation_details: {
            required: "Select cause",
        }

    },
    submitHandler: function() {

        var formData = new FormData($('.form-validate-jquery')[0]);
        var paymentType = $('.payment-type-wrapper a:not(.payment-type)').text();
        formData.append('paymentType', paymentType);
        $.ajax({
            url: $('.form-validate-jquery').attr('action'),
            type: 'POST',
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: function(result) {
                $('.blockMsg').html('<span class="label label-success"><i class="icon-spinner4 spinner"></i>&nbsp; Processing response</span>');
                var data = jQuery.parseJSON(result);
                if (data.status == 'error') {
                    $.each(data.errorfields, function() {
                        $.each(this, function(name, value) {
                            if (name = 'projectmanager') {
                                $('[name*="' + name + '"]').val('');
                            }
                            $('[name*="' + name + '"]').siblings('label').remove();
                            $('[name*="' + name + '"]').after('<span id="' + name + '-error" class="validation-error-label" for="' + name + '">' + value + '</span>');
                        });
                    });
                    $('.tabbable a.legitRipple:first').trigger('click');
                } else {
                    if (data.status == 'success') {

                        $('#donationForm').css('display', 'none');
                        if (paymentType == 'Give One Time') {
                            //window.location="https://www.payumoney.com/paybypayumoney/#/BE9C7552C6E400F9999DF4B809B028A3"; //Online Y4d

                            window.location = "https://www.payumoney.com/paybypayumoney/#/BE9C7552C6E400F9999DF4B809B028A3";
                            PNotify.removeAll();
                            new PNotify({
                                text: data.message,
                                type: 'success',
                                delay: 2000,
                                buttons: {
                                    closer_hover: false

                                }
                            });
                        } else {
                            // Checkout details as a json
                            var options = data;
                            /**
                             * The entire list of Checkout fields is available at
                             * https://docs.razorpay.com/docs/checkout-form#checkout-fields
                             */
                            options.handler = function(response) {
                                document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                                document.getElementById('razorpay_signature').value = response.razorpay_signature;
                                document.getElementById('razorpay_method').value = data.method;
                                document.razorpayform.submit();
                            };

                            // Boolean whether to show image inside a white frame. (default: true)
                            options.theme.image_padding = false;

                            options.modal = {
                                ondismiss: function() {
                                    console.log("This code runs when the popup is closed");
                                },
                                // Boolean indicating whether pressing escape key 
                                // should close the checkout form. (default: true)
                                escape: true,
                                // Boolean indicating whether clicking translucent blank
                                // space outside checkout form should close the form. (default: false)
                                backdropclose: false
                            };

                            var rzp = new Razorpay(options);
                            rzp.open();
                            e.preventDefault();
                            /*document.getElementById('rzp-button1').onclick = function(e){
                                rzp.open();
                                e.preventDefault();
                            }*/
                        }

                    } else {
                        if (data.status == 'fail') {
                            PNotify.removeAll();
                            new PNotify({
                                text: data.message,

                                type: 'fail',

                                delay: 2000,

                                buttons: {
                                    closer_hover: false
                                }
                            });
                            location.reload();
                        }
                    }
                }
            }
        }).fail(function() {
            $('.blockMsg').html('<span class="label label-danger"><i class="icon-spinner4 spinner"></i>&nbsp; Oops! 500 Internal Server Error occured try again</span>');
            new PNotify({
                addclass: 'alert alert-styled-left',
                type: 'error',
                text: 'Oops! 500 Internal Server Error occured try again',
                buttons: {
                    closer_hover: false
                }
            });
        });

    }
});
</script>