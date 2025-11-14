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
	.input-field.col.s12 {
	    margin-top: 10px;
	}
	.dropdown-content li {
	    background-color: #fff;

	}
	.note-box{
	    display: none;
	    padding: 10px;
	    border: 1px solid red;
	    background: rgba(255, 115, 65, 0.09);
	    margin-top: 35px;
	    margin-bottom: -35px;
	    color: red;
	    font-size: 12px;
	}
	.note-box b{
	    font-size: 14px;
	}
	.dropdown-content li:hover,
	.dropdown-content li.active,
	.dropdown-content li.selected {
	    background-color: #d7d7d7 !important;
	}
	.required {
	    color: #F00;
	}
	.lpe-com-main{
	    width: 100%;
	}
	.lpe-right form{
	    padding: 10px;
	}
	@media screen and (min-width: 480px) {
	    .accountDetail {
	        left: 65px;
	    }
	}
	.myCustomBtn{
		line-height: 20px;
		height: 150px;
		padding:5px;
		font-weight: normal;
		text-transform:unset;
	}
	.lpe-com-new1{
		width: 60%;
	}
	.lpe-com-new2{
		width: 40%;
	}
	@media screen and (min-width: 480px) {
	    .myCustomBtn{
	    	height: 100px;
	    }  
	}
	@media screen and (max-width: 990px) {
	    .lpe-com-new1,.lpe-com-new2{
	    	width: 100%;
	    }
	}
</style>
<section class="list-page-enq" style="margin-top:46px">
    <div class="container">
        <div class="row">
            <div class="lpe-com-main">
                <div class="lpe-com lpe-right lpe-com-new1" style="padding-bottom:150px;">
                    <form id="donationForm" action="<?php echo base_url();?>donate/recurringPayment" class="contact-form row form-validate-jquery" method="post" enctype="multipart/form-data">
                        <h3>Donation Form</h3>
                        <div class="row payment-type-wrapper">
                            <div class="col s6">
                                <a href="javascript:void(0)" class="waves-effect waves-light btn-large full-btn" style="font-size:12px">Donate Monthly</a>
                            </div>
                            <div class="col s6">
                                <a href="javascript:void(0)" class="waves-effect waves-light btn-large full-btn payment-type" style="font-size:12px">Donate One Time</a>
                            </div>
                        </div>
                        <div class="row chec-out-pay-wrapper" id="recurring">
                            <div class="chec-out-pay">
                                <h5>Select Payment Type</h5>
                                <input name="paymentMethod" value="card" type="radio" id="pay1">
                                <label for="pay1">Card</label>
                                <input name="paymentMethod" value="emandate" type="radio" checked="" id="pay2">
                                <label for="pay2">Netbanking</label>
                               <input name="paymentMethod" value="upi" type="radio" id="pay3">
                                <label for="pay3">UPI</label>
                                <div class="note-box">
                                   Please note, you can only complete this payment using <b>BHIM App</b> or <b>PayTM App</b> linked to <b>SBI</b> or <b>ICIC</b> bank.
                                </div> 
                            </div>
                            <div class="row input-field col s12 text-left" style="font-size: 14px;">Malnutrition Campaign :</div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtn300" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 500</b><br/>Nutrition Kit for 1 Child</button>
                            </div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtn500" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 750</b><br/>Nutrition + Personal Hygiene Kit for 1 Child</button>
                            </div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtn1000" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 1200</b><br/>Nutrition + Personal Hygiene + Food Kit for 1 Child</button> 
                            </div>
                            <div class="row input-field col s12 text-left" style="font-size: 14px;">Education Campaign :</div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtn700" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 700</b><br/>1yr Education support for 1 Primary(1st-4th)Girl kid</button> 
                            </div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtn1500" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 1500</b><br/>1yr Education Support for 1 Secondary(7-10th)Girl Child</button> 
                            </div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtn2500" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 2500</b><br/>1 Library Support</button> 
                            </div>
                            <div class="row input-field col s12 text-left" style="font-size: 14px;">Digital Literacy Campaign :</div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtn400" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 500</b><br/>Support for Digital Training for 1 Child</button>
                            </div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtn1250" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 1250</b><br/>Support for Digital tab for 1 Child</button> 
                            </div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtn3000" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 3000</b><br/>Support for Digitalisation of School</button> 
                            </div>
                        </div>
                        <div class="row chec-out-pay-wrapper" id="oneTime" style="display: none">
                            <div class="row input-field col s12 text-left" style="font-size: 14px;">Malnutrition Campaign :</div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtnOne3000" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 3000</b><br/>Nutrition Kit for 1 Child</button>
                            </div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtnOne5000" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 5000</b><br/>Nutrition + Personal Hygiene Kit for 1 Child</button>
                            </div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtnOne10000" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 10000</b><br/>Nutrition + Personal Hygiene + Food Kit for 1 Child</button> 
                            </div>
                            <div class="row input-field col s12 text-left" style="font-size: 14px;">Education Campaign :</div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtnOne7000" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 7000</b><br/>1yr Education support for 1 Primary(1st-4th)Girl kid</button> 
                            </div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtnOne15000" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 15000</b><br/>1yr Education Support for 1 Secondary(7-10th)Girl Child</button> 
                            </div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtnOne25000" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 25000</b><br/>1 Library Support</button> 
                            </div>
                            <div class="row input-field col s12 text-left" style="font-size: 14px;">Digital Literacy Campaign :</div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtnOne4000" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 4000</b><br/>Support for Digital Training for 1 Child</button>
                            </div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtnOne12500" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 12500</b><br/>Support for Digital tab for 1 Child</button> 
                            </div>
                            <div class="input-field col s4">
                                <button type="button" id="preAmtBtnOne30000" class="waves-effect waves-light btn-large full-btn payment-type myCustomBtn"><b>₹ 30000</b><br/>Support for Digitalisation of School</button> 
                            </div> 
                        </div>
                        <div class="row">            
                            <div class="input-field col s12" style="margin-top: 15px;margin-bottom: 5px;">
                                <button style="height: 40px" type="button" id="preAmtBtnCustom" class="waves-effect waves-light btn-large full-btn myCustomBtn"><b>Other Amount</b></button>
                            </div>
                        </div>
                        <div class="row">                            
                            <div class="input-field col s12 text-left">
                                <input id="amount" name="amount" type="text" class="validate">
                                <label for="amount">Amount <span class="required">*</span></label>
                            </div>
                        </div>                        
                        <div class="row" id="ChargeBetweenDiv">
                            <div class="chec-out-pay" style="padding-top:10px">                                
                                <h6 style="font-size: 16px;font-weight: normal;">Charge Between Dates:</h6>
                                <input name="ChargeBetween" value="1 - 5 of Every Month" type="radio" checked="" id="ChargeBetween1">
                                <label for="ChargeBetween1" style="font-weight:normal">1 - 5 of Month</label>
                                <input name="ChargeBetween" value="5 - 10 of Every Month" type="radio" id="ChargeBetween2">
                                <label for="ChargeBetween2" style="font-weight:normal">5 - 10 of Month</label>
                                <input name="ChargeBetween" value="10 - 20 of Every Month" type="radio" id="ChargeBetween3">
                                <label for="ChargeBetween3" style="font-weight:normal">10 - 20 of Month</label>
                                <input name="ChargeBetween" value="20 - 30 of Every Month" type="radio" id="ChargeBetween4">
                                <label for="ChargeBetween4" style="font-weight:normal">20 - 30 of Month</label>
                            </div>
                        </div>                        
                        <div class="row"  id="ChargeFromDiv">
                            <div class="chec-out-pay" style="padding-top:10px">                                
                                <h6 style="font-size: 16px;font-weight: normal;">Payment Start From:</h6>
                                <input name="ChargeFrom" value="1" type="radio" checked="" id="ChargeFrom1">
                                <label for="ChargeFrom1" style="font-weight:normal">Charge Now</label>
                                <input name="ChargeFrom" value="2" type="radio" id="ChargeFrom2">
                                <label for="ChargeFrom2" style="font-weight:normal">Charge from Next Month</label>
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
                                <input type="submit" value="Donate" class="waves-effect waves-light btn-large full-btn list-red-btn"> </div>
                        </div>                        
                        <div class="row"  id="discontinue">
                            <div class="chec-out-pay" style="padding:10px 10px 0px">                                
                                <a style="font-size: 10px;font-weight: normal;" href="<?php echo base_url();?>contact_us/3">Unsubscribe Monthly Donation</a>
                            </div>
                        </div>
                    </form>
                    <form name='razorpayform' style="display:none" id="razorpayform" action="<?php echo base_url();?>donate/verify" method="POST">
                        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                        <input type="hidden" name="razorpay_signature" id="razorpay_signature">
                        <input type="hidden" name="razorpay_method" id="razorpay_method">
                        <input type="hidden" name="razorpay_amount" id="razorpay_amount">
                        <input type="hidden" name="razorpay_type" id="razorpay_type">
                        <table border="0">
                            <tr>
                                <td></td>
                                <td><button id="rzp-button1">Register for eMandate</button></td>
                            </tr>
                        </table>
                    </form>
                </div>
                <div class="lpe-com lpe-left accountDetail lpe-com-new2" style="position: relative;padding:0px;">
                    <h2 style="font-size: 40px;text-align: left;color: #EF6036;">Account Details</h2>
                    <h3>General A/C:</h3><br>
                    <h5>Name - Y4D Foundation<br>
                        Ac. No - 50200015341070<br>
                        Bank - HDFC Bank<br>
                        Branch - Pimple Saudagar, Pune <br>
                        IFSC - HDFC0002524<br /><br /></h5>
                    <h3>FCRA A/C:</h3><br>
                    <h5>Name - Y4D Foundation<br>
                        Ac. No - 40102695602 (FCRA SAVINGS ACCOUNT)<br>
                        Bank - State Bank of India SBI<br>
                        Branch - New Delhi Main Branch <br>
						IFSC - SBIN0000691 <br>
						SWIFT - SBININBB104 <br>
                        Address - FCRA Cell, 4th Floor, State Bank of India, New Delhi Main Br 11, Sansad Marg, New Delhi-110001</h5>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $this->load->view('common/footer'); ?>
<script type="text/javascript" src="<?php echo base_url();?>assets/js/jquery.validate.min.js"></script>
<script type="text/javascript" src="<?php echo base_url();?>admin/assets/js/pnotify.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.blockUI/2.70/jquery.blockUI.js"></script>
<script type="text/javascript">
	$(document).ready(function() {
	    $('.payment-type-wrapper a').click(function(e) {
	        $('.payment-type-wrapper a').addClass('payment-type');
	        $(this).removeClass('payment-type');
	        if($(this).text() == 'Donate Monthly') {
	            $('#oneTime').hide();
	            $('#recurring').show();
	            $('#pay2').prop("checked", true);
	            $('#preAmtBtn300').addClass('payment-type');
	            $('#preAmtBtn500').addClass('payment-type');
	            $('#preAmtBtn1000').addClass('payment-type');
	            $('#preAmtBtn700').addClass('payment-type');
	            $('#preAmtBtn1500').addClass('payment-type');
	            $('#preAmtBtn2500').addClass('payment-type');
	            $('#preAmtBtn400').addClass('payment-type');
	            $('#preAmtBtn1250').addClass('payment-type');
	            $('#preAmtBtn3000').addClass('payment-type');
	            $('#preAmtBtnCustom').removeClass('payment-type');
	    		$("input[name=amount]:text").val('').blur();
                $('#ChargeBetweenDiv').css('display', 'block');
                $('#ChargeFromDiv').css('display', 'block');
                $('#discontinue').css('display', 'block');
	        }else if($(this).text() == 'Donate One Time') {            
	            $('#recurring').hide();
	            $('#oneTime').show();
	            $('#preAmtBtn3000').addClass('payment-type');
	            $('#preAmtBtn5000').addClass('payment-type');
	            $('#preAmtBtn10000').addClass('payment-type');
	            $('#preAmtBtn7000').addClass('payment-type');
	            $('#preAmtBtn15000').addClass('payment-type');
	            $('#preAmtBtn25000').addClass('payment-type');
	            $('#preAmtBtn4000').addClass('payment-type');
	            $('#preAmtBtn12500').addClass('payment-type');
	            $('#preAmtBtn30000').addClass('payment-type');
	            $('#preAmtBtnCustom').removeClass('payment-type');
	            $("input[name=amount]:text").val('').blur();
                $('#ChargeBetweenDiv').css('display', 'none');
                $('#ChargeFromDiv').css('display', 'none');
                $('#discontinue').css('display', 'none');
	        }
	    });
	    $('input[name="paymentMethod"]').change(function (e) {
	        if($(this).val() == 'upi'){
	            $('.note-box').show();              
                $('#ChargeFromDiv').css('display', 'none');
	        }else if($(this).val() == 'emandate'){
	            $('.note-box').hide();
                $('#ChargeFromDiv').css('display', 'block');
	        }else{
                $('.note-box').hide();
                $('#ChargeFromDiv').css('display', 'none');
            }
	    });
	});
	$("button").click(function() {
	    if(this.id=='preAmtBtn300'){
	    	$('#preAmtBtn300').removeClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('500').focus();
	    }else if(this.id=='preAmtBtn500'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').removeClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('750').focus();
	    }else if(this.id=='preAmtBtn1000'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').removeClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('1200').focus();
	    }else if(this.id=='preAmtBtn700'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').removeClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('700').focus();
	    }else if(this.id=='preAmtBtn1500'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').removeClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('1500').focus();
	    }else if(this.id=='preAmtBtn2500'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').removeClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('2500').focus();
	    }else if(this.id=='preAmtBtn400'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').removeClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('500').focus();
	    }else if(this.id=='preAmtBtn1250'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').removeClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('1250').focus();
	    }else if(this.id=='preAmtBtn3000'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').removeClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('3000').focus();
	    }else if(this.id=='preAmtBtnOne3000'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').removeClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('3000').focus();
	    }else if(this.id=='preAmtBtnOne5000'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').removeClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('5000').focus();
	    }else if(this.id=='preAmtBtnOne10000'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').removeClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('10000').focus();
	    }else if(this.id=='preAmtBtnOne7000'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').removeClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('7000').focus();
	    }else if(this.id=='preAmtBtnOne15000'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').removeClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('15000').focus();
	    }else if(this.id=='preAmtBtnOne25000'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').removeClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('25000').focus();
	    }else if(this.id=='preAmtBtnOne4000'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').removeClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('4000').focus();
	    }else if(this.id=='preAmtBtnOne12500'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').removeClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('12500').focus();
	    }else if(this.id=='preAmtBtnOne30000'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').removeClass('payment-type');
	    	$('#preAmtBtnCustom').addClass('payment-type');	    	
	    	$("input[name=amount]:text").val('30000').focus();
	    }else if(this.id=='preAmtBtnCustom'){
	    	$('#preAmtBtn300').addClass('payment-type');
	    	$('#preAmtBtn500').addClass('payment-type');
	    	$('#preAmtBtn1000').addClass('payment-type');
	    	$('#preAmtBtn700').addClass('payment-type');
	    	$('#preAmtBtn1500').addClass('payment-type');
	    	$('#preAmtBtn2500').addClass('payment-type');
	    	$('#preAmtBtn400').addClass('payment-type');
	    	$('#preAmtBtn1250').addClass('payment-type');
	    	$('#preAmtBtn3000').addClass('payment-type');
	    	$('#preAmtBtnOne3000').addClass('payment-type');
	    	$('#preAmtBtnOne5000').addClass('payment-type');
	    	$('#preAmtBtnOne10000').addClass('payment-type');
	    	$('#preAmtBtnOne7000').addClass('payment-type');
	    	$('#preAmtBtnOne15000').addClass('payment-type');
	    	$('#preAmtBtnOne25000').addClass('payment-type');
	    	$('#preAmtBtnOne4000').addClass('payment-type');
	    	$('#preAmtBtnOne12500').addClass('payment-type');
	    	$('#preAmtBtnOne30000').addClass('payment-type');
	    	$('#preAmtBtnCustom').removeClass('payment-type');
	    	$("input[name=amount]:text").val('').focus();
	    }
	});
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
	    errorPlacement: function(error, element) {
	        if (element.parents('div').hasClass("checker") || element.parents('div').hasClass("choice") || element.parent().hasClass('bootstrap-switch-container')) {
	            if (element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
	                error.appendTo(element.parent().parent().parent().parent());
	            } else {
	                error.appendTo(element.parent().parent().parent().parent().parent());
	            }
	        }
	        else if (element.parents('div').hasClass('checkbox') || element.parents('div').hasClass('radio')) {
	            error.appendTo(element.parent().parent().parent());
	        }
	        else if (element.parents('div').hasClass('has-feedback') || element.hasClass('select2-hidden-accessible')) {
	            error.appendTo(element.parent());
	        }
	        else if (element.parents('label').hasClass('checkbox-inline') || element.parents('label').hasClass('radio-inline')) {
	            error.appendTo(element.parent().parent());
	        }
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
	            min: 200
	        },
	        fullname: {
	            required: true
	        },
	        localaddress: {
	            required: true
	        },
	        email: {
	            required: true,
	            email: true
	        },
	        mobileno: {
	            required: true
	        }
	    },
	    messages: {
	        amount: {
	            required: "Amount is required",
	            number: "Amount is invalid",
	            min: "It is financially unviable for us to process transactions which are less than Rs 200"
	        },
	        fullname: {
	            required: "Fullname is required",
	        },
	        localaddress: {
	            required: "Local address is required",
	        },
	        email: {
	            required: "Email is required",
	            email: "Enter valid email",
	        },
	        mobileno: {
	            required: "Mobile number is required",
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
                beforeSend:function(){
                    $.blockUI();
                    $('.blockOverlay').css('z-index', '9000');
                    $('.blockPage').css('z-index', '9500');
                },
	            success: function(result) {
	                /*$('.blockMsg').html('<span class="label label-success"><i class="icon-spinner4 spinner"></i>&nbsp; Processing response</span>');*/
	                var data = jQuery.parseJSON(result);
	                var base_url='<?php echo base_url();?>';
	                if (data.status == 'error') {
	                    $.each(data.errorfields, function() {
	                        $.each(this, function(name, value) {
	                            $('[name*="' + name + '"]').siblings('label').remove();
	                            $('[name*="' + name + '"]').after('<span id="' + name + '-error" class="validation-error-label" for="' + name + '">' + value + '</span>');
	                        });
	                    });
	                    $('.tabbable a.legitRipple:first').trigger('click');
	                } else {
	                    if (data.status == 'success') {
	                        $('#donationForm').css('display', 'none');
	                        if (paymentType == 'Donate One Time') {
                                razorpay_options = {
                                    key: data.key,
                                    amount: data.amount,
                                    name: data.title,
                                    description: data.description,
                                    netbanking: true,
                                    currency: data.currency,
                                    prefill: {
                                        name:data.username,
                                        email: data.useremail,
                                        contact: data.usercontact
                                    },
                                    notes: {
                                        soolegal_order_id: data.description,
                                    },
                                    handler: function (transaction) {
                                        var formData = new FormData();    
                                        formData.append( 'razorpay_payment_id', transaction.razorpay_payment_id );
                                        formData.append( 'merchant_order_id', data.description );
                                        /*formData.append( 'username', data.username);
                                        formData.append( 'useremail', data.useremail );
                                        formData.append( 'usercontact', data.usercontact );*/
                                        formData.append( 'merchant_total', data.amount );
                                        $.ajax({
                                            url: data.return_url,
                                            data: formData,
                                            processData: false,
                                            contentType: false,
                                            type: 'POST',
                                            beforeSend:function(){
												$.blockUI();
												$('.blockOverlay').css('z-index', '9000');
												$('.blockPage').css('z-index', '9500');
                                            },
                                            success: function(result){
                                            	var dataP = jQuery.parseJSON(result);
                                        		$.unblockUI();
                                        		window.location=base_url+'home';
                        	                    /*PNotify.removeAll();
                	                            new PNotify({
                	                                text: dataP.message,
                	                                type: dataP.status,
                	                                delay: 2000,
                	                                buttons: {
                	                                    closer_hover: false
                	                                }
                	                            });*/
                                            }
                                        });
                                    },
                                    "modal": {
                                        "ondismiss": function(){
                    	                    PNotify.removeAll();
											$.unblockUI();
            	                            new PNotify({
            	                                text: 'You cancelled payment. Please try again to complete the payment.',
            	                                type: 'fail',
            	                                delay: 2000,
            	                                buttons: {
            	                                    closer_hover: false
            	                                }
            	                            });
                                        }
                                    }
                                };
                                razorpaySubmit();
	                        } else {
	                            var options = data;
	                            options.handler = function(response) {
	                                document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
	                                document.getElementById('razorpay_signature').value = response.razorpay_signature;
	                                document.getElementById('razorpay_method').value = data.method;
	                                document.getElementById('razorpay_amount').value = data.amount;
	                                document.getElementById('razorpay_type').value = data.paymentType;
	                                document.razorpayform.submit();
	                            };
	                            options.theme.image_padding = false;
	                            options.modal = {
	                                ondismiss: function() {
	                                    $('#donationForm').css('display', 'block');
	                                },
	                                escape: true,
	                                backdropclose: false
	                            };
	                            var rzp = new Razorpay(options);
	                            rzp.open();
	                            e.preventDefault();
	                        }
	                    } else {
	                        if (data.status == 'fail') {
	                            PNotify.removeAll();
								$.unblockUI();
	                            new PNotify({
	                                text: data.message,
	                                type: 'fail',
	                                delay: 2000,
	                                buttons: {
	                                    closer_hover: false
	                                }
	                            });
	                        }
	                    }
	                }
	            }
	        }).fail(function() {
	            /*$('.blockMsg').html('<span class="label label-danger"><i class="icon-spinner4 spinner"></i>&nbsp; Oops! 500 Internal Server Error occured try again</span>');*/
				$.unblockUI();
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
	var razorpay_submit_btn, razorpay_instance;
	function razorpaySubmit(el){
	    if(typeof Razorpay == 'undefined'){
	        setTimeout(razorpaySubmit, 200);
	        if(!razorpay_submit_btn && el){
	            razorpay_submit_btn = el;
	            el.disabled = true;
	            el.value = 'Please wait...';  
	        }
	    } else {
	        if(!razorpay_instance){
	            razorpay_instance = new Razorpay(razorpay_options);
	            if(razorpay_submit_btn){
	                razorpay_submit_btn.disabled = false;
	                razorpay_submit_btn.value = "Pay Now";
	            }
	        }
	        razorpay_instance.open();
	    }
	}
</script>