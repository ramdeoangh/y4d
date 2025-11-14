<div class="content-panel-toggler"><i class="os-icon os-icon-grid-squares-22"></i><span>Sidebar</span></div>

<div class="content-i">
    <div class="content-box">
        <!--START - Recent Ticket Comments-->
        <div class="element-wrapper">
            <h6 class="element-header">Beneficiary user module</h6>
            <div class="element-box-tp">
                <div class="controls-above-table">
                    <div class="row">
                        <div class="col-sm-12" style="text-align: right"><a href="javascript:void(0);" onclick="addNewModule();" class="btn btn-sm btn-primary"><i class="os-icon os-icon-ui-22"></i><span>Add Beneficiary User</span></a>

                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                <form action="<?php echo base_url();?>admin/beneficiary_credentials/multiselect_action" method="post" name="myform" id="myform" onsubmit="return validateForm();">
                    <table class="table table-padded" width="100%" id="crud_table">
                        <thead>
                            <tr>
                                <th></th>
                                <th><div class="checkbox"><label><input type="checkbox" class="control-primary case"  id="check"></label></div></th>
                                <th>id</th>
                                <th>Username</th>
                                <th>Email</th>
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
                <div class="modal-header"><h5 id="exampleModalLabel" id="add"  add class="modal-title">Add Beneficiary User</h5><button type="button" data-dismiss="modal" id="closes" class="close" aria-label="Close"><span aria-hidden="true"> ×</span></button></div>
                <div class="modal-body">
                    <form id="beneficiaryModule" method="post" class="form-validate">
                        <div class="steps-w">
                            <div class="step-contents">
                                <div class="step-content active" id="stepContent1">
                                    <div class="form-group">
                                        <label> Username</label> <span class="text-danger">*
                                        <input type="text" placeholder="Username" name="username" class="form-control">
                                        <input type="hidden" name="hiddenid" id="hiddenid" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label> Email</label> <span class="text-danger">*
                                        <input type="text" placeholder="Email" name="email" class="form-control">
                                    </div>
                                    <div class="form-group" id="password">
                                        <label> Password</label> <span class="text-danger">*
                                        <input type="password"  placeholder="Password" name="password" class="form-control">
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

