<link rel="stylesheet" href="<?php echo base_url();?>assets/admin/css/timepicker.css">
<link rel="stylesheet" href="<?php echo base_url();?>assets/admin/css/timepicker.min.css">
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

<style type="text/css">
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
            <h6 class="element-header">Mediatalk module</h6>
            <div class="element-box-tp">
                <div class="controls-above-table">
                    <div class="row">
                        <div class="col-sm-12" style="text-align: right"><a href="javascript:void(0);" onclick="addNewModule();" class="btn btn-sm btn-primary"><i class="os-icon os-icon-ui-22"></i><span>Add Mediatalk</span></a>

                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                <form action="<?php echo base_url();?>admin/mediatalk/multiselect_action" method="post" name="myform" id="myform" onsubmit="return validateForm();">
                    <table class="table table-padded" width="100%" id="crud_table">
                        <thead>
                            <tr>
                                <th></th>
                                <th><div class="checkbox"><label><input type="checkbox" class="control-primary case"  id="check"></label></div></th>
                               <th>Images </th>
                               <th>video</th>
                               <th>Status</th>
                               <th>Action </th>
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
                <div class="modal-header"><h5 id="exampleModalLabel" id="add"  add class="modal-title">Add Mediatalk</h5><button type="button" data-dismiss="modal" id="closes" class="close" aria-label="Close"><span aria-hidden="true"> ×</span></button></div>
                <div class="modal-body">
                    <form id="mediatalkModule" method="post" class="form-validate" enctype="multipart/form-data">
                        <div class="steps-w">
                            <div class="step-contents">
                                <div class="step-content active" id="stepContent1">
                                <!--  <div class="form-group">
                                    <label><b>Video</b><label><br>(mp4)</br/></label><span class="required_field">*</span></label>
                                         <select class="form-control" name="video" id="drop_down">
                                             <option value="0">Select</option>
                                              <option id="drop_down1" value="1">Youtube/facebook</option>
                                              <option id="drop_down2" value="2">Upload</option>
                                         </select>

                                         <div id="msg" style="color:red;""></div>
                                   
                                    </div> -->

                                    <div class="form-group">
                                       <label for=""><b>Video</b><label><br>(mp4)</br/></label></label>
                                       <select class="form-control" name="video" id="drop_down">
                                       <option value="">Select</option>
                                          <option id="drop_down1" value="1">Youtube/facebook</option>
                                          <option id="drop_down2" value="2">Upload</option>
                                       </select>
                                    </div>

                                    <div class="form-group" id="inputfield" style="display:none;">
                                        <input class="form-control" type="url" placeholder="e.g. https://www.youtube.com"  id="link" value="" name="link" style="width: 100%">
                                        <span style="color:red"></span>
                                        <input type="hidden" name="media_id" id="media_id" class="form-control">

                                    </div>

                                    <div class="form-group" id="inputimage" style="display:none;">
                                        <input type="file" placeholder=".Mp4" id="video" accept="video/mp4" title = "Choose a video please" value="" name="link">
                                        <small><strong>Note: </strong> Only select .mp4 file</small>
                                        <span style="color:red"></span>
                                      
                                        <div id="editvideo" style="display:none"> 
                                            <video id="videosource" accept="video/*" src="" width="320" height="240" controls>
                                            </video>
                                        </div>
                                    </div>


                                   <div class="form-group upload-btn-wrapper">
                                          <label class="col-md-3 control-label">Image
                                          </label>
                                          <button class="browse_btn">Choose file</button>
                                             <input type="file" id="pro-image" accept="image/*"  name="image" class="form-control">
                                         </div>
                                     
                                     <div class="form-group">
                                       <label class="col-md-3 control-label"></label>                  
                                       <div class="col-sm-8">                    
                                       <img width="100px" height="100px" id="blah" src="<?php echo base_url();?>assets/img/defult.png" alt="No image">
                                       </div>
                                     </div>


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