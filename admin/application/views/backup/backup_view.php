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
            <h6 class="element-header">
                Backups            </h6>
            <div class="element-box-tp">
                <div class="controls-above-table">
                    <div class="row">
                        <div class="col-sm-12" style="text-align: right">
                            <?php if (is_having_permission('add', $moduleId)) {?>
                            <a class="btn btn-sm btn-primary" href="javascript:void(0);" onclick="addNewModule();">
                                <i class="os-icon os-icon-ui-22">
                                </i>
                                    <span id="addbutton">
                                        Take Backup
                                    </span>
                            </a>
                            <?php }?>
                        </div>
                    </div>
                </div>
                <form action="<?php echo base_url(); ?>backup/multiselect_action" id="myform" method="post" name="myform" onsubmit="return validateForm();">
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
                            <select class="form-control" id="listaction" name="listaction" style="margin-left: 10px;position: relative">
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
                        <div class="col-4 col-md-2">
                            <input class="btn btn-primary " name="submit" style="padding:9px 15px;margin-left: -13px;margin-top: 1px;" type="submit" value="Go">
                            </input>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!--END - Recent Ticket Comments-->
    </div>
    <div aria-hidden="true" class="backup-module modal fade animated show-on-load" role="dialog">
        <div class="modal-dialog modal-md modal-centered" role="document">
            <div class="modal-content">
                <div class="modal-header faded">
                    <h5 class="modal-title" id="exampleModalLabel">
                        Database Backup
                    </h5>
                    <button aria-label="Close" class="close" data-dismiss="modal" type="button">
                        <span aria-hidden="true">
                            ×
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <form class="form-validate-jquery" action="<?php echo base_url(); ?>backup/addedit" encytype="multipart/form-data" id="addEditForm" method="post">
                        <div class="steps-w">
                            <div class="step-contents">
                                <div class="step-content active" id="stepContent1">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="">Database Tables</label>
                                                <span class="text-danger">*</span>
                                                <select name="databasename" class="form-control" onchange="getType(this);">
                                                    <option value="">Select</option>
                                                    <option value="1">All Tables</option>
                                                    <option value="2">Selected Tables</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12" id="selectTable">
                                            <div class="form-group" id="adderror">
                                                <label for="">Tables</label>
                                                <span class="text-danger">*</span>
                                                     <select name="tables[]" data-placeholder="Select tables" class="form-control"  id="tables" multiple="true" style="width:515px;">
                                                         <?php
$tablelist = $this->db->list_tables();
foreach ($tablelist as $value) {
	?>
                                                            <option value="<?php echo $value; ?>"><?php echo $value; ?></option>
                                                            <?php
}
?>
                                                     </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-buttons-w text-right">
                                        <button class="btn btn-primary ladda-button" id="submitForm" type="submit">
                                            Submit
                                        </button>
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

