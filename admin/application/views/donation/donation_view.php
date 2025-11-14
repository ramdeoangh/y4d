<div class="content-panel-toggler">
    <i class="os-icon os-icon-grid-squares-22">
    </i>
    <span>
        Sidebar
    </span>
</div>
<div class="content-i">
    <div class="content-box">
        <div class="element-wrapper">
            <div class="controls-above-table element-header">
                <div class="row">
                    <div class="col-5 col-lg-7">
                        <h6>
                        Donation                        </h6>
                    </div>
                    <div class="col-7 col-lg-5" style="text-align: right">
                        <?php if(is_having_permission('add',$moduleId)) { ?>                       <!-- <button style="padding: 0.2rem 0.3rem;" class="btn btn-xs btn-primary" type="button" id="bulk-import" title="" data-toggle="popover" data-placement="bottom" data-html="true" data-content='<form id="upload_excel" style="text-align: center;padding-top: 15px;padding:0.350rem 0px;" action="<?php echo base_url();?>Donation/upload_excel"><div class="row"><div class="form-group upload-btn-wrapper"> <input class="form-control" id="bulkImport" name="excelFile" type="file"> </div></div><div class="col-md-12"><button class="btn bg-warning btn-xs" type="button" id="popovercancel"><b><i class="icon-cross2"></i></b> Cancel</button>  <button class="btn bg-primary btn-xs" type="submit" style="color: #fff;">Upload</button></div></form><hr/><span class="label border-left-danger label-striped" style="font-size:13px">Use attached sample excel file format</span><ul class="mail-attachments" style="list-style-type: none;margin-top:10px;padding-left:0px;margin-bottom:0px;"><li style="display: inline-flex;"><div class="mail-attachments-preview"><i class="fa fa-file-excel-o fa-2x"></i></div><div class="mail-attachments-content" style="float: left;padding-left: 10px;font-size: 13px;margin-top: -7px;"><span style="font-size: 14px;" class="text-semibold">Donation_sample.xlsx</span><ul class="list-inline list-inline-condensed no-margin"><li><a onclick="return createExcel(16);" href="javascript:void(0);">Download</a></li></ul></div></li></ul>' data-container="body" data-original-title="" aria-describedby="popover583942"><i class="ti-import" style="font-weight: bold;">
                            </i><span>Bulk Import</span></button> -->
                        <a class="btn btn-xs btn-success" href="javascript:void(0);" style="padding: 0.2rem 0.3rem" onclick="addNewModule();">
                            <i class="fa fa-plus">
                            </i>
                            <span>
                                Add Donation                            </span>
                        </a>
                        <?php } ?>                    </div>
                </div>
            </div>
            <div class="element-box-tp">
                <form action="<?php echo base_url();?>Donation/multiselect_action" id="myform" method="post" name="myform" onsubmit="return validateForm();">
                    <div class="table-responsive">
                        <table class="table table-padded" id="crud_table" width="100%">
                            <!-- All Data will be filled from ajax-->
                        </table>
                        <table class="table table-padded" width="100%" id="crud_table_skeleton">
                            <tr role="row" class="odd">
                                <td>
                                    <div class="ssc-square"></div>
                                </td>
                            </tr>
                            <tr role="row">
                                <td>
                                    <div class="ssc-square"></div>
                                </td>
                            </tr>
                            <tr role="row" class="odd">
                                <td>
                                    <div class="ssc-square"></div>
                                </td>
                            </tr>
                            <tr role="row">
                                <td>
                                    <div class="ssc-square"></div>
                                </td>
                            </tr>
                            <tr role="row" class="odd">
                                <td>
                                    <div class="ssc-square"></div>
                                </td>
                            </tr>
                            <tr role="row" class="odd">
                                <td>
                                    <div class="ssc-square"></div>
                                </td>
                            </tr>
                            <tr role="row" class="odd">
                                <td>
                                    <div class="ssc-square"></div>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="row">
                        <div class="form-group" style="margin-left: 10px;">
                            <select class="form-control select2" id="listaction" name="listaction" style="margin-left: 10px;position: relative">
                                <option value="">
                                    Select Action
                                </option>
                                <!-- <option value="1">
                                    Active
                                </option>
                                <option value="2">
                                    Deactive
                                </option>
                                <option value="3">
                                    Delete
                                </option> -->
                                <option value="4">
                                    Charge Now
                                </option>
                            </select>
                        </div>
                        <div class="col-4 col-md-2">
                            <input class="btn btn-primary ladda-button" name="submit" style="padding:9px 15px;margin-left: -13px;margin-top: 1px;" type="submit" value="Go">

                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!--END - Recent Ticket Comments-->
    </div>
    <div aria-hidden="true" class="donation-module modal fade animated show-on-load" role="dialog" >
        <div class="modal-dialog modal-md modal-centered" role="document">
            <div class="modal-content">
                <div class="modal-header faded">
                    <h5 class="modal-title" id="donationModalLabel">
                        Donation                    </h5>
                    <button aria-label="Close" class="close" data-dismiss="modal" type="button">
                        <span aria-hidden="true">
                            ×
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <form data-recordId="0" class="form-validate-jquery" action="<?php echo base_url();?>Donation/addedit" encytype="multipart/form-data" id="addEditForm" method="post">
                        <div class="steps-w">
                            <div class="step-contents">
                                <div class="step-content active" id="stepContent1">
                                    <div class="row">
                                        
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="FullName">
                                                    Full Name
                                                </label>
                                                
                                                <span class="text-danger">
                                                    *
                                                </span>
                                                

                                                                                                <input class="form-control" name="FullName" id="FullName"  placeholder="Full Name" type="text">

                                            </div>
                                        </div>
                                        
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="Address">
                                                    Address
                                                </label>
                                                

                                                                                                <input class="form-control" name="Address" id="Address"  placeholder="Address" type="text">

                                            </div>
                                        </div>
                                        
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="PanCard">
                                                    PAN Card
                                                </label>
                                                

                                                                                                <input class="form-control" name="PanCard" id="PanCard"  placeholder="PAN Card" type="text">

                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="Email">
                                                    Email
                                                </label>
                                                                                                                                                <input class="form-control" name="Email" id="Email"  placeholder="Email" type="email">

                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="MobileNumber">
                                                    Mobile Number
                                                </label>
                                                
                                                <span class="text-danger">
                                                    *
                                                </span>
                                                

                                                                                                <input class="form-control" name="MobileNumber" id="MobileNumber"  placeholder="Mobile Number" type="text">

                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="Amount">
                                                    Amount
                                                </label>
                                                
                                                <span class="text-danger">
                                                    *
                                                </span>
                                                

                                                                                                <input class="form-control" name="Amount" id="Amount"  placeholder="Amount" type="text">

                                            </div>
                                        </div>
                                                                                <div class="col-md-6">
                                            <div class="form-group">
                                             <label for="PaymentType">
                                                 Payment Type                                             </label>
                                             
                                                                                          <div>
                                                                                                    <div class="pretty p-default p-round">
                                                        <input type="radio" name="PaymentType" value="One Time">
                                                        <div class="state p-success">
                                                            <label>One Time</label>
                                                        </div>
                                                    </div>&nbsp;

                                                                                                       <div class="pretty p-default p-round">
                                                        <input type="radio" name="PaymentType" value="Monthly">
                                                        <div class="state p-success">
                                                            <label>Monthly</label>
                                                        </div>
                                                    </div>&nbsp;

                                                                                                </div>
                                             </div>
                                         </div>
                                                                             </div>
                                    <div class="form-buttons-w text-right">
                                        <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                                        <button class="btn btn-success ladda-button" id="submitForm" type="submit">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modal_full" class="modal fade animated show-on-load" role="dialog" >
    <div class="modal-dialog modal-full modal-centered" role="document">
        <div class="modal-content">
            <div class="modal-header faded">
                <h5 class="modal-title">Bulk Import Donation</h5>
                <button aria-label="Close" class="close" data-dismiss="modal" type="button">
                    <span aria-hidden="true">
                        ×
                    </span>
                </button>
            </div>

            <div class="modal-body" style="background: #F2F4F8;">
                                <form action="<?php echo base_url();?>Donation/all_multiselect_action/16" method="post" name="myform1" id="myexcelform" onsubmit="return validateBulkImportFile(this,1,this.submited);">
                    <div style="margin: 0 0 20px 20px;position: absolute;" id="multiaction">
                        <button onclick="this.form.submited=this.value;" class="btn btn-success btn-labeled btn-xlg legitRipple" type="submit" value="1"><b><i class="icon-floppy-disk"></i></b> Save All </button>
                        <button onclick="this.form.submited=this.value;" class="btn btn-primary btn-labeled btn-xlg legitRipple" type="submit" value="2"><b><i class="icon-floppy-disk"></i></b> Save Selected </button>
                        <button onclick="this.form.submited=this.value;" class="btn btn-danger btn-labeled btn-xlg legitRipple" type="submit" value="3"><b><i class="icon-trash"></i></b> Skip Selected & Save </button>
                        <input type="hidden" name="filename" id="filename">
                    </div>
                    <div class="table-responsive">
                        <table class="table table-padded" id="excel-data-tables" style="width: 100%;">

                        </table>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
<div class="modal fade" id="cropImagePop"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <div class="modal-body">
            <div id="upload-demo" class="center-block" style="padding-left:25px;padding-right:25px;"></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" id="cropImageBtn" class="btn btn-primary">Crop</button>
        </div>
    </div>
</div>
</div>
