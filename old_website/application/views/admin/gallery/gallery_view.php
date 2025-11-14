
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<style type="text/css">

.preview-images-zone > .preview-image:first-child {
    height: 150px !important;
    width: 150px !important;
}
  .preview-images-zone > .preview-image {
      
      height: 150px !important;
     
      width: 150px !important;
      }
      .image-zone{
        padding-top: 0px !important;
      }
      .image-zone > img{
        border-radius: 35px !important;
      }
      .image-cancel {
          padding: 17px !important;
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
        }
        .form-text.with-errors{
          top:20px;
          width: 200px;
          color: #f00;
        }
      
</style>

<?php if($this->session->flashdata('csv_error')){?>
<div class="alert alert-info alert-styled-left alert-arrow-left alert-component">
      <button data-dismiss="alert" class="close" type="button"><span>×</span><span class="sr-only">Close</span></button>
      <h6 class="alert-heading text-semibold"><?php echo $this->session->flashdata('csv_error');?></h6>
      
      </div>
<?php } ?>

<div class="content-panel-toggler"><i class="os-icon os-icon-grid-squares-22"></i><span>Sidebar</span></div>
<div class="content-i">
    <div class="content-box">
        <!--START - Recent Ticket Comments-->
        <div class="element-wrapper">
            <h6 class="element-header">Gallery module</h6>
            <div class="element-box-tp">
                <div class="controls-above-table">
                    <div class="row">
                        <div class="col-sm-12" style="text-align: right"><a href="javascript:void(0);" id="add" onclick="addNewModule();" class="btn btn-sm btn-primary"><i class="os-icon os-icon-ui-22"></i><span>Add Gallery</span></a>

                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                <form action="<?php echo base_url();?>admin/gallery/multiselect_action" method="post" name="myform" id="myform" onsubmit="return validateForm();">
                    <table class="table table-padded" width="100%" id="crud_table">
                        <thead>
                            <tr>
                                <th></th>
                                <th><div class="checkbox"><label><input type="checkbox" class="control-primary case"  id="check"></label></div></th>
                                <th>Image </th>
                                <th>Category</th>
                                <th>Featured</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                    </table>
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group" style="margin: 0 0 20px 20px;" id="multiaction">
                                <select class="form-control" name="listaction" id="listaction" style="margin-left: 10px;position: relative">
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
                                     <option value="4">
                                       Feature 
                                      </option>
                                      <option value="5">
                                        Un-Feature
                                       </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <input type="submit" name="submit" value="Go" class="btn btn-primary" style="margin-left: 5px;height: 35px;margin-top: 1px"<br/><br/>
                        </div>
                    </div>
              
                 </form>
                </div>

            </div>
        </div>
        <!--END - Recent Ticket Comments-->
    </div>





   <!--  <div id="modal_form_horizontal_gallery" aria-hidden="true" class="crud-cu-module modal fade animated show-on-load" role="dialog" tabindex="-1">
        <div class="modal-dialog modal-centered" role="document" id="modal_form_horizontal">
            <div class="modal-content">
                <div class="modal-header"><h5 id="exampleModalLabel" id="add"  add class="modal-title">Edit Image Description</h5><button type="button" data-dismiss="modal" id="closes" class="close" aria-label="Close"><span aria-hidden="true"> ×</span></button></div>
                <div class="modal-body">
                    <form id="galleryImageDescription" method="post" class="form-validate" enctype="multipart/form-data">
                        
                    </form>
                </div>
            </div>
        </div>
    </div> -->


    <div id="modal_add_form_horizontal" aria-hidden="true" class="crud-cu-module modal fade animated show-on-load" role="dialog" tabindex="-1">
        <div class="modal-dialog modal-centered" role="document" id="modal_form_horizontal">
            <div class="modal-content">
                <div class="modal-header"><h5 id="exampleModalLabel" id="add"  add class="modal-title">Add Gallery</h5><button type="button" data-dismiss="modal" id="closes" class="close" aria-label="Close"><span aria-hidden="true"> ×</span></button></div>
                <div class="modal-body">
                    <form id="galleryModule" method="post" class="form-validate" enctype="multipart/form-data">
                        <div class="steps-w">
                            <div class="step-contents">
                                <div class="step-content active" id="stepContent1">

                                <div class="form-group">
                                   <label for=""><b>category</b></label>
                                   <select class="form-control" name="category" id="category">
                                   <option value="">Select</option>
                                   <option id="drop_down1" value="Skilling">Skilling</option>
                                   <option id="drop_down2" value="Plan Your Future">Plan Your Future</option>
                                   <option id="drop_down3" value="Book 4 Purpose">Book 4 Purpose</option>
                                   <option id="drop_down4" value="Women Empowerment">Women Empowerment</option>
                                   <option id="drop_down5" value="Digitization of schools">Digitization of schools</option>
                                   <option id="drop_down6" value="Promoting Sports">Promoting Sports</option>
                                   <option id="drop_down7" value="Combating Malnutrition">Combating Malnutrition</option>
                                   <option id="drop_down8" value="Environmental Conservation">Environmental Conservation</option>
                                   <option id="drop_down9" value="Krishi Udyog Vikas Kendra">Krishi Udyog Vikas Kendra</option>
                                   <option id="drop_down10" value="Krishi Gurukul">Krishi Gurukul</option>
                                   <option id="drop_down11" value="Samridh Kisan">Samridh Kisan</option>
                                   <option id="drop_down12" value="New India Conclave">New India Conclave</option>
                                   <option id="drop_down13" value="Indis 1st">Indis 1st</option>
                                   <option id="drop_down14" value="Pillars of New India">Pillars of New India</option>
                                   <option id="drop_down15" value="Young Thinkers Series">Young Thinkers Series</option>
                                   <option id="drop_down16" value="Become Volunteer">Become Volunteer</option>
                                   <option id="drop_down17" value="Chapters">Chapters</option>
                                   <option id="drop_down18" value="Consultancy Services for implementation of CSR">Consultancy Services for implementation of CSR</option>
                                   <option id="drop_down19" value="CSR Projects">CSR Projects</option>
                                   <option id="drop_down20" value="Facilitate Employee Engagement">Facilitate Employee Engagement</option>
                                   </select>
                                </div>


                          <!-- <div class="form-group">
                          <label> Select category <span class="required_field">*</span></label>
                                  <select class="form-control" name="category" id="category">
                                      <option value="0">Select</option>
                                       <option id="drop_down1" value="Skilling">Skilling</option>
                                       <option id="drop_down2" value="Plan Your Future">Plan Your Future</option>
                                       <option id="drop_down3" value="Book 4 Purpose">Book 4 Purpose</option>
                                       <option id="drop_down4" value="Women Empowerment">Women Empowerment</option>
                                       <option id="drop_down5" value="Digitization of schools">Digitization of schools</option>
                                       <option id="drop_down6" value="Promoting Sports">Promoting Sports</option>
                                       <option id="drop_down7" value="Combating Malnutrition">Combating Malnutrition</option>
                                       <option id="drop_down8" value="Environmental Conservation">Environmental Conservation</option>
                                       <option id="drop_down9" value="Krishi Udyog Vikas Kendra">Krishi Udyog Vikas Kendra</option>
                                       <option id="drop_down10" value="Krishi Gurukul">Krishi Gurukul</option>
                                       <option id="drop_down11" value="Samridh Kisan">Samridh Kisan</option>
                                       <option id="drop_down12" value="New India Conclave">New India Conclave</option>
                                       <option id="drop_down13" value="Indis 1st">Indis 1st</option>
                                       <option id="drop_down14" value="Pillars of New India">Pillars of New India</option>
                                       <option id="drop_down15" value="Young Thinkers Series">Young Thinkers Series</option>
                                       <option id="drop_down16" value="Become Volunteer">Become Volunteer</option>
                                       <option id="drop_down17" value="Chapters">Chapters</option>
                                       <option id="drop_down18" value="Consultancy Services for implementation of CSR">Consultancy Services for implementation of CSR</option>
                                       <option id="drop_down19" value="CSR Projects">CSR Projects</option>
                                       <option id="drop_down20" value="Facilitate Employee Engagement">Facilitate Employee Engagement</option>
                                  </select>
                                  <div id="msg" style="color:red;"></div>
                             </div> -->

                                <div class="form-group">
                                   <label>Feature Album </label>&nbsp;&nbsp;
                               <input type="checkbox" class="control-primary" name="featured"  id="featured">
                                </div>
                                   
                                  <div class="form-group upload-btn-wrapper">
                                          <label class="col-md-3 control-label">Image<span class="required_field">*</span>
                                          </label>
                                          <button class="browse_btn">Choose file</button>
                                             <input type="file" id="pro-image"  name="userFiles[]" class="form-control" multiple>
                                             <input type="hidden" id="album_id"  name="album_id" class="form-control">
                                      </div>
                                       <div class="preview-images-zone" id="showImage">
                                       </div>
                                       <div style="color:red;" id="error"></div>
                                       <div class="text-right"><b>Note:</b>Upload Image size(400*225)</div>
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
