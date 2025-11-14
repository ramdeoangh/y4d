<link rel="stylesheet" href="<?php echo base_url();?>assets/admin/css/timepicker.css">
<link rel="stylesheet" href="<?php echo base_url();?>assets/admin/css/timepicker.min.css">
<!-- <link rel="stylesheet" href="<?php echo base_url();?>assets/css/summernote.css">
<link rel="stylesheet" href="<?php echo base_url();?>assets/css/summernote-bs4.css">
<link rel="stylesheet" href="<?php echo base_url();?>assets/css/summernote-lite.css"> -->
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css">

 <link rel="stylesheet" href="<?php echo base_url();?>assets/admin/css/bootstrap-tagsinput.css"> 
 <style>
    .bootstrap-tagsinput .tag {
        background-color: #5bc0de;
        border-bottom-left-radius: 4px;
        border-bottom-right-radius: 4px;
        border-top-left-radius: 4px;
        border-top-right-radius: 4px;
        color: white;
        margin-right: 2px;
        padding-bottom: 2px;
        padding-left: 5px;
        padding-right: 5px;
        padding-top: 2px;
    }
        .preview-images-zone > .preview-image {
        float: left !important;
        height: 90px;
        margin-bottom: 5px;
        margin-right: 5px;
        position: relative;
        width: 90px;
    }

    .upload-btn-wrapper {
         position: relative;
         overflow: hidden;
         display: inline-block;
       }

       .browse_btn {
         border: 2px solid #1F8EE7;
         color: white;
         background-color: #1F8EE7;
         padding: 8px 20px;
         border-radius: 8px;
         font-size: 15px;
         font-weight: bold;
         cursor: pointer;
         display: block;
       }

       .upload-btn-wrapper input[type=file] {
         font-size: 100px;
         position: absolute;
         left: 0;
         top: 0;
         opacity: 0;
         cursor: pointer;
       }
</style> 

<div class="content-panel-toggler"><i class="os-icon os-icon-grid-squares-22"></i><span>Sidebar</span></div>


<div class="content-i">
    <div class="content-box">
        <!--START - Recent Ticket Comments-->
        <div class="element-wrapper">
            <h6 class="element-header">Cause module</h6>
            <div class="element-box-tp">
                <div class="controls-above-table">
                    <div class="row">
                        <div class="col-sm-12" style="text-align: right"><a href="javascript:void(0);" id="add" onclick="addNewModule();" class="btn btn-sm btn-primary"><i class="os-icon os-icon-ui-22"></i><span>Add Cause</span></a>

                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                <form action="<?php echo base_url();?>admin/causes/multiselect_action" method="post" name="myform" id="myform" onsubmit="return validateForm();">
                    <table class="table table-padded" width="100%" id="crud_table">
                        <thead>
                            <tr>
                                <th></th>
                                <th><div class="checkbox"><label><input type="checkbox" class="control-primary case"  id="check"></label></div></th>
                                <th>Cause Image</th>
                                <th>Cause Name</th> 
                                <th>Cause Raised Total</th> 
                                <th>Cause Raised</th>
                                <th>Cause Goal</th>
                                <th>Status</th>
                                <th>Action</th>

                            </tr>
                        </thead>
                    </table>
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group" id="multiaction">
                                <select class="form-control" name="listaction" id="listaction">
                                      <option value="">
                                        Select Action
                                      </option>                     
                                      <option value="1">
                                        Active
                                      </option>                     
                                      <option value="2">
                                        Deactive
                                      </option>
                                      <option value="3">
                                        Delete
                                         </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <input type="submit" name="submit" value="Go" class="btn btn-primary" style="margin-left: 5px;height: 35px;margin-top: 1px"><br/><br/>
                        </div>
                    </div>
              
                 </form>
                </div>

            </div>
        </div>
        <!--END - Recent Ticket Comments-->
    </div>
    <div aria-hidden="true" class="crud-cu-module modal fade animated show-on-load" role="dialog" tabindex="-1">
        <div class="modal-dialog modal-centered" role="document" id="modal_form_horizontal">
            <div class="modal-content">
                <div class="modal-header"><h5 id="exampleModalLabel" id="add"  add class="modal-title">Add Cause</h5><button type="button" data-dismiss="modal" id="closes" class="close" aria-label="Close"><span aria-hidden="true"> ×</span></button></div>
                <div class="modal-body">
                    <form  id="causeModule" method="post" class="form-validate" enctype="multipart/form-data">
                        <div class="steps-w">
                            <div class="step-contents">
                                <div class="step-content active" id="stepContent1">
                                    <div class="form-group">
                                        <label> Cause Name <span class="required_field">*</span></label>
                                        <input type="text" name="cause_name" id="cause_name"  placeholder="Enter Cause name" class="form-control">
                                    </div>

                                  <div class="form-group">
                                    <label> Cause Category <span class="required_field">*</span></label></label>  
                                      <select multiple data-role="tagsinput" class="category" id="category" name="category">
                                      </select>
                                    </div> 

                                    <div class="form-group">
                                        <label> Cause Raised <span class="required_field">*</span></label></label>  
                                        <input type="text"  name="cause_raised" id="cause_raised"  placeholder="Enter Cause Raised" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label> Cause Goal <span class="required_field">*</span></label></label>
                                        <input type="text" name="cause_goal" id="cause_goal" placeholder="Enter Cause Goal" class="form-control">
                                        <span class="error" style="display:none">Cause Raised value should be less than Cause Goal</span>
                                    </div>

                                    <div class="form-group">
                                        <label> Cause Description <span class="required_field">*</span></label></label>
                                        <textarea name="cause_description" id="cause_description" placeholder="Enter Cause Description"  class="form-control" ></textarea>

                                        <input type="hidden" name="cause_id" id="cause_id" class="form-control">
                                    </div>

                                   
                                   <div class="form-group upload-btn-wrapper">
                                        <label class="col-md-3 control-label">Image<span class="required_field">*</span>
                                        </label>
                                        <button class="browse_btn">Choose file</button>
                                           <input type="file" id="pro-image"  name="userFiles[]" class="form-control" multiple>
                                       </div>

                                       <div class="preview-images-zone" id="showImage">
                                       </div>
                                       <div style="color:red;" id="error"></div>
                                    <div class="form-buttons-w text-right">
                                        <button type="submit" id="submitForm" class="btn btn-primary">Submit</button>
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
<section class="copy" style="position:absolute; bottom:0;width: 100%">
    <div class="container" style="padding-top:0px;">
        <p>Designed and developed by <a target="_blank" href="http://www.unichronic.com/">Unichronic Systems Pvt Ltd</a></p>
    </div>
</section>