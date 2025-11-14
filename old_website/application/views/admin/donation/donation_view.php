<div class="content-panel-toggler"><i class="os-icon os-icon-grid-squares-22"></i><span>Sidebar</span></div>

<div class="content-i">
    <div class="content-box">
        <!--START - Recent Ticket Comments-->
        <div class="element-wrapper">
            <h6 class="element-header">Donation module</h6>
            <div class="element-box-tp">
                <div class="controls-above-table">
                    <div class="row">
                        <div class="col-sm-12" style="text-align: right"><a href="javascript:void(0);" id="add" onclick="addNewModule();" class="btn btn-sm btn-primary"><i class="os-icon os-icon-ui-22"></i><span>Add Donation</span></a>

                        </div>
                    </div>
                </div>
                <div class="row">
                  <div class="col-md-3">
                  </div>
                  <div class="col-md-3">
                  <a class="element-box el-tablo" href="#">
                      <div class="label">Total Amount for Volunteer</div>
                      <?php
                     if(!empty($volunteerAmount['amount']))
                      {
                        ?>
                        <div class="value"> <img src="<?php echo base_url()?>/assets/img/rupee-indian_318-41989.jpg" alt="Smiley face" height="25" width="25"><?php echo $volunteerAmount['amount'];?></div>
                        <?php

                      }
                      else
                       {
                         ?>
                         <div class="value"> <img src="<?php echo base_url()?>/assets/img/rupee-indian_318-41989.jpg" alt="Smiley face" height="25" width="25"><?php echo 0 ?></div>

                         <?php
                       }
                       ?>
                      
                  </a>
                  </div>


                  <div class="col-md-3">
                  <a class="element-box el-tablo" href="#">
                      <div class="label">Total Amount of Donation</div>
                      <?php
                      if(!empty($totalAmount['amount']))
                      {
                        ?>
                        <div class="value"> <img src="<?php echo base_url()?>/assets/img/rupee-indian_318-41989.jpg" alt="Smiley face" height="25" width="25"><?php echo $totalAmount['amount'];?></div>
                        <?php

                      }
                      else
                       {
                         ?>
                         <div class="value"> <img src="<?php echo base_url()?>/assets/img/rupee-indian_318-41989.jpg" alt="Smiley face" height="25" width="25"><?php echo 0 ?></div>

                         <?php
                       }
                       ?>
                      
                  </a>
                  </div>
                  <div class="col-md-3">
                  </div>
                </div>

                <div class="table-responsive">
                <form action="<?php echo base_url();?>admin/donation/multiselect_action" method="post" name="myform" id="myform" onsubmit="return validateForm();">
                    <table class="table table-padded" width="100%" id="crud_table">
                        <thead>
                            <tr>
                                <th><div class="checkbox"><label><input type="checkbox" class="control-primary case"  id="check"></label></div></th>
                               <th>Full Name </th>
                               <th>Mobile Number</th>
                               <th>Category</th>
                               <th>Email</th>
                               <th>Amount</th>
                               <th>Payment Type</th>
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


    <div id="donationDetails" aria-hidden="true" class="crud-cu-module modal fade animated show-on-load1" role="dialog" tabindex="-1">
        <div class="modal-dialog modal-centered" role="document" id="modal_form_horizontal1">
            <div class="modal-content">
                <div class="modal-header"><h5 id="exampleModalLabel" id="add"  add class="modal-title">Donation Details</h5><button type="button" data-dismiss="modal" id="closes" class="close" aria-label="Close"><span aria-hidden="true"> ×</span></button></div>
                <div class="modal-body">
                <form  method="post"  enctype="multipart/form-data">
               
                </form>
                </div>
            </div>
        </div>
    </div>

    <div aria-hidden="true" class="crud-cu-module modal fade animated show-on-load" role="dialog" tabindex="-1">
        <div class="modal-dialog modal-centered" role="document" id="modal_form_horizontal">
            <div class="modal-content">
                <div class="modal-header"><h5 id="exampleModalLabel" id="add"  add class="modal-title">Add Donation</h5><button type="button" data-dismiss="modal" id="closes" class="close" aria-label="Close"><span aria-hidden="true"> ×</span></button></div>
                <div class="modal-body">
                    <form id="donationModule" method="post" class="form-validate">
                        <div class="steps-w">
                            <div class="step-contents">
                                <div class="step-content active" id="stepContent1">
                                      <div class="form-group">
                                          <label for=""> Full Name</label> <span class="text-danger">*
                                         <input type="text" name="fullname" placeholder="Enter Full name" class="form-control">
                                      </div>

                                      <div class="form-group">
                                          <label>Local Address</label> <span class="required_field">*</span>
                                          <textarea name="localaddress" id='localaddress' placeholder="Enter Local Address"  class="form-control"></textarea>
                                          <input type="hidden" name="donation_id" id="donation_id" class="form-control">
                                      </div>
                                        

                                    <div class="form-group">
                                        <label> Email Address </label> <span class="text-danger">*</span>
                                        <input id="demo" type="email" name="email" class="form-control pickatime"  placeholder="Enter Email Id"/>
                                    </div>
                                    

                                    <div class="form-group">
                                        <label> PAN Card </label> <span class="text-danger">*</span>
                                        <input type="text" name="pancard" id="pancard"  placeholder="Enter PAN Card Number" class="form-control">
                                    </div>

                                    <div class="form-group">
                                        <label> Mobile Number </label> <span class="text-danger">*</span>
                                        <input id="demo1" type="text" name="mobileno" class="form-control pickatime"  placeholder="Enter Mobile No"/>
                                    </div>

                                    <div class="form-group">
                                       <label for="">Donation Causes</label>
                                       <select class="form-control" name="donation_details" id="drop_down">
                                       <option value="">Select</option>
                                          <option id="drop_down1" value="0">General Donation</option>
                                                    <?php
                                                    //print_r($causes);die;
                                                        if(!empty($causes))

                                                    {?>

                                             <?php foreach ($causes as $cause) 

                                            { 

                                                ?>
                                                <option value="<?php echo $cause['id']?>"> <?php echo $cause['cause_name'];?> </option>

                                          <?php }
                                            }
                                          ?>
                                         
                                       </select>
                                    </div>

                                    <div class="form-group">
                                    <label>Contribution </label>
                                      <input type="text" name="amount" class="form-control"  placeholder="Enter Amount"/>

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