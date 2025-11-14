<div class="content-panel-toggler"><i class="os-icon os-icon-grid-squares-22"></i><span>Sidebar</span></div>

 <?php if($this->session->flashdata('success')){?>
<div class="alert alert-block alert-success fade in">
    <a class="close" aria-hidden="true" href="#" data-dismiss="alert">X</a>
    <p style="font-size:15px"><?php echo $this->session->flashdata('success');?></p>  
</div>
 <?php } ?>
 
 <?php if($this->session->flashdata('csv_error')){?>
<div class="alert alert-block alert-danger fade in" >
     <a class="close" aria-hidden="true" href="#" data-dismiss="alert">X</a>             
     <p><?php echo $this->session->flashdata('csv_error');?></p>
 </div>
 <?php } ?>
 <?php if($this->session->flashdata('cancel')){?>
 <div class="alert alert-block alert-success fade in">
     <a class="close" aria-hidden="true" href="#" data-dismiss="alert">X</a>             
     <p><?php echo $this->session->flashdata('cancel');?></p>
 </div>
 <?php } ?>


<div class="content-i">
    <div class="content-box">
        <!--START - Recent Ticket Comments-->
        <div class="element-wrapper">
            <h6 class="element-header">Beneficiary details module</h6>
            <div class="element-box-tp">
                <div class="controls-above-table">
                    <div class="row">
                        <div class="col-sm-12" style="text-align: right"><a href="javascript:void(0);" onclick="addNewModule();" class="btn btn-sm btn-primary"><i class="os-icon os-icon-ui-22"></i><span>Add Beneficiary details </span></a>

                          <button class="btn btn-sm btn-success" data-target="#csvJob" data-toggle="modal"> <i class="fa  fa-file-text-o"></i> Add Bulk Beneficiary Details</button>

                        </div>
                    </div>
                </div>


                <div id="csvJob" aria-hidden="true" class="crud-cu-module modal fade animated show-on-load1" role="dialog" tabindex="-1">
                    <div class="modal-dialog modal-centered" role="document" id="modal_form_horizontal">
                        <div class="modal-content">
                            <div class="modal-header"><h5 id="exampleModalLabel" id="add"  add class="modal-title">Add Beneficiary Details</h5><button type="button" data-dismiss="modal" id="closes" class="close" aria-label="Close"><span aria-hidden="true"> ×</span></button></div>
                            <div class="modal-body">
                            <form  action="<?php echo base_url();?>admin/beneficiarydetails/add_csv" method="post"  enctype="multipart/form-data">

                            <div class="form-group">
                              <label class="col-sm-2 control-label">Add CSV </label>
                              <div class="col-sm-10 controls">
                                <input type="file" class="file-input" id="imgInp2" name="csvfile">
                              </div>
                            </div>
                            <div class="form-group">
                                  <div class="col-sm-offset-2 col-sm-10">
                                  Download sample csv file
                                   <a href="<?php echo base_url();?>uploads/csv/beneficiary_samples.csv" > <i class="os-icon os-icon-download"></i></a>
                                  </div>
                            </div>
                            <div class="modal-footer background-login">
                              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                              <input type="submit" class="btn btn-primary"  id="submitCsvUser" value="Submit">
                            </div>
                            </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                <form action="<?php echo base_url();?>admin/beneficiarydetails/multiselect_action" method="post" name="myform" id="myform" onsubmit="return validateForm();">
                    <table class="table table-padded" width="100%" id="crud_table">
                        <thead>
                            <tr>
                                <th></th>
                                <th><div class="checkbox"><label><input type="checkbox" class="control-primary case"  id="check"></label></div></th>
                               <th>Name</th>
                                 <th>Parent Name</th>
                                 <th>Email</th>
                                 <th>start_date</th>
                                 <th>Action</th>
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
                <div class="modal-header"><h5 id="exampleModalLabel" id="add"  add class="modal-title">Add Beneficiary Detail</h5><button type="button" data-dismiss="modal" id="closes" class="close" aria-label="Close"><span aria-hidden="true"> ×</span></button></div>
                <div class="modal-body">
                    <form id="beneficiaryDetail" method="post" class="form-validate">
                        <div class="steps-w">
                            <div class="step-contents">
                                <div class="step-content active" id="stepContent1">
                                    <div class="form-group">
                                        <label> Name of Beneficiaries</label> <span class="text-danger">*</span>
                                        <input type="text" placeholder="Enter beneficiary name" name="beneficiary_name" class="form-control">
                                        <input type="hidden" name="beneficiary_detail_id" id="beneficiary_detail_id" class="form-control">
                                    </div>

                                    <div class="form-group">
                                        <label> Name of Parents of Beneficiaries</label> <span class="text-danger">*</span>
                                        <input type="text" placeholder="Enter beneficiary parent name" name="beneficiary_parent_name" class="form-control">
                                    </div>

                                    <div class="form-group">
                                        <label>Select Date of activity</label> 
                                        <div class="date-input">
                                            <input class="single-daterange form-control" id='start_date' name="start_date" placeholder="04/12/2018" type="text" value="04/12/2018">
                                        </div>
                                    </div>


                                    <div class="form-group">
                                       <label for="">Age Group</label>
                                       <select class="form-control" name="age_group" id="age_group">
                                       <option value="">Select</option>
                                          <option value="10-20">10-20</option>
                                          <option value="20-30">20-30</option>
                                          <option value="30-40">30-40</option>
                                          <option value="40-50">40-50</option>
                                          <option value="50-60">50-60</option>
                                          <option value="60-70">60-70</option>
                                                    
                                       </select>
                                    </div>

                                    <div class="form-group">
                                       <label for="">Select State</label>
                                       <select class="form-control" name="state" id="state">
                                       <option value="">Select</option>
                                                    <?php
                                                    //print_r($causes);die;
                                                        if(!empty($state))

                                                    {?>

                                             <?php  foreach ($state as $key => $value)

                                            { 
                                                ?>
                                                <option value="<?php echo $value['id']?>"> <?php echo $value['name'];?> </option>

                                          <?php }
                                            }
                                          ?>
                                         
                                       </select>
                                    </div>
                                    <div class="form-group">
                                       <label for="">District</label>
                                       <select class="form-control" name="dist" id="dist">
                                      
                                       </select>
                                    </div>
                                    <div class="form-group">
                                        <label> Village</label> 
                                        <input type="text" placeholder="Enter village name" name="village" class="form-control">
                                    </div>

                                    <div class="form-group">
                                        <label> Email</label> 
                                        <input type="text" placeholder="Enter email" name="email" class="form-control">
                                    </div>

                                    <div class="form-group">
                                        <label> Name of the Program</label> 
                                        <input type="text" placeholder="Enter programme name" name="programme_name" class="form-control">
                                    </div>

                                    <div class="form-group">
                                        <label>In Association with</label> 
                                        <input type="text" placeholder="Enter association" name="association" class="form-control">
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

