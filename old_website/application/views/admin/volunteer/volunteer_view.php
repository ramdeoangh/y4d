<div class="content-panel-toggler"><i class="os-icon os-icon-grid-squares-22"></i><span>Sidebar</span></div>

<div class="content-i">
    <div class="content-box">
        <!--START - Recent Ticket Comments-->
        <div class="element-wrapper">
            <h6 class="element-header">Volunteer module</h6>
            <div class="element-box-tp">
                <div class="controls-above-table">
                    <div class="row">
                        <!-- <div class="col-sm-12" style="text-align: right"><a href="#" class="btn btn-sm btn-success"><i class="os-icon os-icon-ui-44"></i><span>Download CSV</span></a><a href="#" class="btn btn-sm btn-danger"> <i class="os-icon os-icon-ui-15"></i><span>Delete</span></a><a href="javascript:void(0);" id="add"  class="btn btn-sm btn-primary"><i class="os-icon os-icon-ui-22"></i><span>Contact</span></a> -->

                        </div>
                    </div>
                    <h5>Total Amount</h5>
                    <div class="row">

                      <div class="col-md-3">

                      <a class="element-box el-tablo" href="#">
                          <div class="label">Small size T-shirt</div>
                          <?php
                          if(!empty($totalAmountSmallsize['amount']))
                          {
                            ?>
                            <div class="value"> <img src="<?php echo base_url()?>/assets/img/rupee-indian_318-41989.jpg" alt="Smiley face" height="25" width="25"><?php echo $totalAmountSmallsize['amount'];?></div>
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
                          <div class="label">Mediun size T-shirt</div>
                          <?php
                          if(!empty($totalAmountMediunsize['amount']))
                          {
                            ?>
                            <div class="value"> <img src="<?php echo base_url()?>/assets/img/rupee-indian_318-41989.jpg" alt="Smiley face" height="25" width="25"><?php echo $totalAmountMediunsize['amount'];?></div>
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
                          <div class="label">Large size T-shirt</div>
                          <?php
                          if(!empty($totalAmountLargesize['amount']))
                          {
                            ?>
                            <div class="value"> <img src="<?php echo base_url()?>/assets/img/rupee-indian_318-41989.jpg" alt="Smiley face" height="25" width="25"><?php echo $totalAmountLargesize['amount'];?></div>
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
                          <div class="label">Extra-Large size T-shirt</div>
                          <?php
                          if(!empty($totalAmountExtraLargesize['amount']))
                          {
                            ?>
                            <div class="value"> <img src="<?php echo base_url()?>/assets/img/rupee-indian_318-41989.jpg" alt="Smiley face" height="25" width="25"><?php echo $totalAmountExtraLargesize['amount'];?></div>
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
                    </div>
                </div>
                <div class="table-responsive">
                <form action="<?php echo base_url();?>admin/volunteer/multiselect_action" method="post" name="myform" id="myform" onsubmit="return validateForm();">
                    <table class="table table-padded" width="100%" id="crud_table">
                        <thead>
                            <tr>
                                <th></th>
                                <th><div class="checkbox"><label><input type="checkbox" class="control-primary case"  id="check"></label></div></th>
                               <th>Full Name </th>
                               <th>Email</th>
                               <th>T-shirt Size</th>
                               <th>Amount</th>
                               <th>Request Status</th>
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


            <div id="volunteerDetails" aria-hidden="true" class="crud-cu-module modal fade animated show-on-load1" role="dialog" tabindex="-1">
                <div class="modal-dialog modal-centered" role="document" id="modal_form_horizontal1">
                    <div class="modal-content">
                        <div class="modal-header"><h5 id="exampleModalLabel" id="add"  add class="modal-title">Volunteer Details</h5><button type="button" data-dismiss="modal" id="closes" class="close" aria-label="Close"><span aria-hidden="true"> ×</span></button></div>
                        <div class="modal-body">
                        <form  method="post"  enctype="multipart/form-data">
                       
                        </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!--END - Recent Ticket Comments-->
    </div>
  
</div>

<section class="copy" style="position:absolute; bottom:0;width: 100%">
    <div class="container">
        <p>Designed and developed by <a target="_blank" href="http://www.unichronic.com/">Unichronic Systems Pvt Ltd</a></p>
    </div>
</section>