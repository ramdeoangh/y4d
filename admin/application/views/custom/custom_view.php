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
                        <?php echo $moduleName; ?>
                        </h6>
                    </div>
                    <div class="col-7 col-lg-5" style="text-align: right">
                        <?php echo '<?php if(is_having_permission(' . "'add'" . ',$moduleId)) { ?>' ?>
                       <button style="padding: 0.2rem 0.3rem;" class="btn btn-xs btn-primary" type="button" id="bulk-import" title="" data-toggle="popover" data-placement="bottom" data-html="true" data-content='<form id="upload_excel" style="text-align: center;padding-top: 15px;padding:0.350rem 0px;" action="<?php echo '<?php echo base_url();?>'; ?><?php echo $moduleCode; ?>/upload_excel"><div class="row"><div class="form-group upload-btn-wrapper"> <input class="form-control" id="bulkImport" name="excelFile" type="file"> </div></div><div class="col-md-12"><button class="btn bg-warning btn-xs" type="button" id="popovercancel"><b><i class="icon-cross2"></i></b> Cancel</button>  <button class="btn bg-primary btn-xs" type="submit" style="color: #fff;">Upload</button></div></form><hr/><span class="label border-left-danger label-striped" style="font-size:13px">Use attached sample excel file format</span><ul class="mail-attachments" style="list-style-type: none;margin-top:10px;padding-left:0px;margin-bottom:0px;"><li style="display: inline-flex;"><div class="mail-attachments-preview"><i class="fa fa-file-excel-o fa-2x"></i></div><div class="mail-attachments-content" style="float: left;padding-left: 10px;font-size: 13px;margin-top: -7px;"><span style="font-size: 14px;" class="text-semibold"><?php echo $moduleCode; ?>_sample.xlsx</span><ul class="list-inline list-inline-condensed no-margin"><li><a onclick="return createExcel(<?php echo $module_id; ?>);" href="javascript:void(0);">Download</a></li></ul></div></li></ul>' data-container="body" data-original-title="" aria-describedby="popover583942"><i class="ti-import" style="font-weight: bold;">
                            </i><span>Bulk Import</span></button>
                        <a class="btn btn-xs btn-success" href="javascript:void(0);" style="padding: 0.2rem 0.3rem" onclick="addNewModule();">
                            <i class="fa fa-plus">
                            </i>
                            <span>
                                Add <?php echo singularize($moduleName); ?>
                            </span>
                        </a>
                        <?php echo '<?php } ?>' ?>
                    </div>
                </div>
            </div>
            <div class="element-box-tp">
                <form action="<?php echo '<?php echo base_url();?>'; ?><?php echo $moduleCode; ?>/multiselect_action" id="myform" method="post" name="myform" onsubmit="return validateForm();">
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
                            <input class="btn btn-primary ladda-button" name="submit" style="padding:9px 15px;margin-left: -13px;margin-top: 1px;" type="submit" value="Go">

                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!--END - Recent Ticket Comments-->
    </div>
    <div aria-hidden="true" class="<?php echo strtolower($moduleCode); ?>-module modal fade animated show-on-load" role="dialog" >
        <div class="modal-dialog modal-md modal-centered" role="document">
            <div class="modal-content">
                <div class="modal-header faded">
                    <h5 class="modal-title" id="<?php echo strtolower($moduleCode); ?>ModalLabel">
                        <?php echo $moduleName; ?>
                    </h5>
                    <button aria-label="Close" class="close" data-dismiss="modal" type="button">
                        <span aria-hidden="true">
                            ×
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <form data-recordId="0" class="form-validate-jquery" action="<?php echo '<?php echo base_url();?>'; ?><?php echo $moduleCode; ?>/addedit" encytype="multipart/form-data" id="addEditForm" method="post">
                        <div class="steps-w">
                            <div class="step-contents">
                                <div class="step-content active" id="stepContent1">
                                    <div class="row">
                                        <?php
if (!empty($attributes)) {
	foreach ($attributes as $value) {
		if ($value['dataType'] == 1 || $value['dataType'] == 8 || $value['dataType'] == 13) {?>

                                        <div class="<?php echo $value['attributeClass']; ?>">
                                            <div class="form-group">
                                                <label for="<?php echo $value['attributeName']; ?>">
                                                    <?php echo $value['displayName']; ?>

                                                </label>
                                                <?php if (!empty($value['validationRules']) && isset($value['validationRules']['required'])) {;?>

                                                <span class="text-danger">
                                                    *
                                                </span>
                                                <?php }?>


                                                <?php if (($value['helpMessage'] != '') && isset($value['helpMessage'])) {;?>
                                                    <a href="javascript:void(0);" title="<?php echo $value['helpMessage']; ?>" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
                                                <?php
}?>
                                                <input class="form-control" name="<?php echo $value['attributeName']; ?>" id="<?php echo $value['attributeName']; ?>"  placeholder="<?php echo $value['displayName']; ?>" type="text">

                                            </div>
                                        </div>
                                        <?php
} else if ($value['dataType'] == 9) {
			?>
                                        <div class="<?php echo $value['attributeClass']; ?>">
                                            <div class="form-group">
                                                <label for="<?php echo $value['attributeName']; ?>">
                                                    <?php echo $value['displayName']; ?>

                                                </label>
                                                <?php if (!empty($value['validationRules']) && isset($value['validationRules']['required'])) {;?>

                                                <span class="text-danger">
                                                    *
                                                </span>
                                                <?php }?>
                                                <?php if (($value['helpMessage'] != '') && isset($value['helpMessage'])) {;?>
                                                    <a href="javascript:void(0);" title="<?php echo $value['helpMessage']; ?>" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
                                                <?php
}?>
                                                <input autocomplete="off" class="form-control" name="<?php echo $value['attributeName']; ?>" id="<?php echo $value['attributeName']; ?>"  placeholder="<?php echo $value['displayName']; ?>" type="password">

                                            </div>
                                        </div>
                                        <?php
} else if ($value['dataType'] == 2) {?>

                                        <div class="<?php echo $value['attributeClass']; ?>">
                                            <div class="form-group">
                                                <label for="<?php echo $value['attributeName']; ?>">
                                                    <?php echo $value['displayName']; ?>

                                                </label>
                                                <?php if (!empty($value['validationRules']) && isset($value['validationRules']['required'])) {;?>

                                                <span class="text-danger">
                                                    *
                                                </span>
                                                <?php }?>
                                                <?php if (($value['helpMessage'] != '') && isset($value['helpMessage'])) {;?>
                                                    <a href="javascript:void(0);" title="<?php echo $value['helpMessage']; ?>" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
                                                <?php
}?>
                                                <div class="date-input">
                                                    <input class="single-daterange form-control" name="<?php echo $value['attributeName']; ?>" id="<?php echo $value['attributeName']; ?>"  placeholder="2019-02-31" type="text">

                                                </div>
                                            </div>
                                        </div>
                                        <?php
} else if ($value['dataType'] == 6) {?>

                                        <div class="<?php echo $value['attributeClass']; ?>">
                                            <div class="form-group">
                                                <label for="<?php echo $value['attributeName']; ?>">
                                                    <?php echo $value['displayName']; ?>

                                                </label>
                                                <?php if (!empty($value['validationRules']) && isset($value['validationRules']['required'])) {;?>

                                                <span class="text-danger">
                                                    *
                                                </span>
                                                <?php }?>
                                                <?php if (($value['helpMessage'] != '') && isset($value['helpMessage'])) {;?>
                                                    <a href="javascript:void(0);" title="<?php echo $value['helpMessage']; ?>" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
                                                <?php
}?>
                                                <div class="date-time-input">
                                                    <input class="single-datetime-daterange form-control" name="<?php echo $value['attributeName']; ?>" id="<?php echo $value['attributeName']; ?>"  placeholder="2019-02-31 16:10:05" type="text">

                                                </div>
                                            </div>
                                        </div>
                                        <?php
} else if ($value['dataType'] == 3 || $value['dataType'] == 19) {?>

                                        <div class="<?php echo $value['attributeClass']; ?>">
                                            <div class="form-group">
                                                <label for="<?php echo $value['attributeName']; ?>">
                                                    <?php echo $value['displayName']; ?>

                                                </label>
                                                <?php if (!empty($value['validationRules']) && isset($value['validationRules']['required'])) {;?>

                                                <span class="text-danger">
                                                    *
                                                </span>
                                                <?php }?>
                                                <?php if (($value['helpMessage'] != '') && isset($value['helpMessage'])) {;?>
                                                    <a href="javascript:void(0);" title="<?php echo $value['helpMessage']; ?>" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
                                                <?php
}?>
                                                <input class="form-control" name="<?php echo $value['attributeName']; ?>" id="<?php echo $value['attributeName']; ?>"  placeholder="<?php echo $value['displayName']; ?>" type="number">

                                            </div>
                                        </div>
                                        <?php
} else if ($value['dataType'] == 4) {?>

                                        <div class="<?php echo $value['attributeClass']; ?>">
                                            <div class="form-group">
                                                <label for="<?php echo $value['attributeName']; ?>">
                                                    <?php echo $value['displayName']; ?>

                                                </label>
                                                <?php if (!empty($value['validationRules']) && isset($value['validationRules']['required'])) {;?>

                                                <span class="text-danger">
                                                    *
                                                </span>
                                                <?php }?>
                                                <?php if (($value['helpMessage'] != '') && isset($value['helpMessage'])) {;?>
                                                    <a href="javascript:void(0);" title="<?php echo $value['helpMessage']; ?>" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
                                                <?php
}?>
                                                <textarea class="form-control" name="<?php echo $value['attributeName']; ?>" id="<?php echo $value['attributeName']; ?>"  placeholder="<?php echo $value['displayName']; ?>" rows="3">
                                                </textarea>
                                            </div>
                                        </div>
                                        <?php
} else if ($value['dataType'] == 5) {?>

                                        <div class="<?php echo $value['attributeClass']; ?>">
                                            <div class="form-group">
                                                <label for="<?php echo $value['attributeName']; ?>">
                                                    <?php echo $value['displayName']; ?>

                                                </label>
                                                <?php if (!empty($value['validationRules']) && isset($value['validationRules']['required'])) {;?>

                                                <span class="text-danger">
                                                    *
                                                </span>
                                                <?php }?>
                                                <?php if (($value['helpMessage'] != '') && isset($value['helpMessage'])) {;?>
                                                    <a href="javascript:void(0);" title="<?php echo $value['helpMessage']; ?>" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
                                                <?php
}?>
                                                <textarea class="form-control" id="<?php echo $value['attributeName']; ?>" name="<?php echo $value['attributeName']; ?>" placeholder="<?php echo $value['displayName']; ?>">
                                                </textarea>
                                            </div>
                                        </div>
                                        <?php
} else if ($value['dataType'] == 7) {?>

                                        <div class="<?php echo $value['attributeClass']; ?>">
                                            <div class="form-group">
                                                <label for="<?php echo $value['attributeName']; ?>">
                                                    <?php echo $value['displayName']; ?>

                                                </label>
                                                <?php if (!empty($value['validationRules']) && isset($value['validationRules']['required'])) {;?>

                                                <span class="text-danger">
                                                    *
                                                </span>
                                                <?php }?>
                                                <?php if (($value['helpMessage'] != '') && isset($value['helpMessage'])) {;?>
                                                    <a href="javascript:void(0);" title="<?php echo $value['helpMessage']; ?>" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
                                                <?php
}?>
                                                <input class="form-control" name="<?php echo $value['attributeName']; ?>" id="<?php echo $value['attributeName']; ?>"  placeholder="<?php echo $value['displayName']; ?>" type="email">

                                            </div>
                                        </div>
                                        <?php
} else if ($value['dataType'] == 11 || $value['dataType'] == 15) {
			?>

                                        <div class="<?php echo $value['attributeClass']; ?>">
                                            <div class="form-group">
                                                <label for="<?php echo $value['attributeName']; ?>">
                                                    <?php echo $value['displayName']; ?>

                                                </label>
                                                <?php if (!empty($value['validationRules']) && isset($value['validationRules']['required'])) {;?>

                                                <span class="text-danger">
                                                    *
                                                </span>
                                                <?php }?>
                                                <?php if (($value['helpMessage'] != '') && isset($value['helpMessage'])) {;?>
                                                    <a href="javascript:void(0);" title="<?php echo $value['helpMessage']; ?>" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
                                                <?php
}?>
                                                    <select data-placeholder="Select <?php echo strtolower($value['displayName']); ?>" id="<?php echo $value['attributeName']; ?>" <?php if ($value['dataType'] == 15) {echo "multiple";}?> class="form-control" name="<?php echo $value['attributeName'];if ($value['dataType'] == 15) {echo "[]";} ?>">

                                                    <?php
if ($value['dataType'] == 11) {
				echo '<option value="">Select ' . strtolower($value['displayName']) . '</option>';
			}
			if ($value['sourceType'] == 1) {
				echo '<?php
                                                        $selectValues="' . $value['source'] . '";
                                                        $selectValues=explode(",", $selectValues);
                                                        if(!empty($selectValues)){
                                                            foreach($selectValues as $key=>$selectValue){
                                                                ?>
                                                                <option value="<?php echo $selectValue;?>"><?php echo $selectValue;?></option>
                                                                <?php
                                                            }
                                                        }?>
                                                        ';
			} else {
				echo '<?php
                                                        $' . $value['attributeName'] . 's=$this->modelbasic->getValues("' . $value['tableReference'] . '","' . $value['valueReference'] . ',' . $value['displayReference'] . '")->result_array();
                                                        if(!empty($' . $value['attributeName'] . 's)){
                                                            foreach($' . $value['attributeName'] . 's as $key=>$' . $value['attributeName'] . '){
                                                                ?>
                                                                <option value="<?php echo $' . $value['attributeName'] . '["' . $value['valueReference'] . '"];?>"><?php echo $' . $value['attributeName'] . '["' . $value['displayReference'] . '"];?></option>
                                                                <?php
                                                            }
                                                        }?>
                                                        ';
			}
			?>
                                                    </select>
                                            </div>
                                        </div>
                                        <?php
} else if ($value['dataType'] == 14) {?>

                                        <div class="<?php echo $value['attributeClass']; ?>">
                                            <div class="form-group">
                                                <label for="<?php echo $value['attributeName']; ?>">
                                                    <?php echo $value['displayName']; ?>

                                                   <?php if (!empty($value['validationRules']) && isset($value['validationRules']['required'])) {;?>

                                                   <span class="text-danger">
                                                       *
                                                   </span>
                                                   <?php }?>

                                                </label>
                                                <?php if (($value['helpMessage'] != '') && isset($value['helpMessage'])) {;?>
                                                    <a href="javascript:void(0);" title="<?php echo $value['helpMessage']; ?>" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
                                                <?php
}?>
                                                <div>
                                                    <input id="<?php echo $value['attributeName']; ?>" data-browse-on-zone-click="true" name="<?php echo $value['attributeName']; ?>[]" type="file" <?php if ($value['fileSelectionType'] == 2) {echo 'multiple';}?>>
                                                </div>
                                            </div>

                                        </div>
                                        <?php
} else if ($value['dataType'] == 17) {?>

                                        <div class="<?php echo $value['attributeClass']; ?>">
                                            <div class="form-group">
                                                <label for="<?php echo $value['attributeName']; ?>"><?php echo $value['displayName']; ?></label>
                                                <input data-on-text="Yes" data-off-text="No" data-on-color="success" data-off-color="danger" type="checkbox" name="<?php echo $value['attributeName']; ?>">
                                            </div>
                                        </div>
                                        <?php
} else if ($value['dataType'] == 10) {
			if ($value['sourceType'] == 1) {
				$checkboxes = explode(",", $value['source']);
				?>
                                        <div class="<?php echo $value['attributeClass']; ?>">
                                            <div class="form-group">
                                             <label for="<?php echo $value['attributeName']; ?>">
                                                 <?php echo $value['displayName']; ?>
                                             </label>
                                             <?php if (!empty($value['validationRules']) && isset($value['validationRules']['required'])) {;?>

                                                <span class="text-danger">
                                                    *
                                                </span>

                                                <?php }?>

                                                <?php if (($value['helpMessage'] != '') && isset($value['helpMessage'])) {;?>
                                                    <a href="javascript:void(0);" title="<?php echo $value['helpMessage']; ?>" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
                                                <?php
}?>
                                             <div>
                                                <?php
foreach ($checkboxes as $checkbox) {
					?>
                                                       <div class="pretty p-icon p-curve checkbox">
                                                           <input class="form-control" type="checkbox" name="<?php echo $value['attributeName']; ?>[]" value="<?php echo trim($checkbox); ?>" >
                                                           <div class="state p-success"><i class="icon fa fa-check"></i><label></label></div>
                                                       </div> <span> <?php echo $checkbox; ?> </span> &nbsp;

                                                   <?php
}
				?>
                                             </div>
                                             </div>
                                         </div>
                                         <?php
} else if ($value['sourceType'] == 2) {
				?>
                                        <div class="<?php echo $value['attributeClass']; ?>">
                                            <div class="form-group">
                                             <label for="<?php echo $value['attributeName']; ?>">
                                                 <?php echo $value['displayName']; ?>
                                             </label>
                                             <?php if (!empty($value['validationRules']) && isset($value['validationRules']['required'])) {;?>

                                                <span class="text-danger">
                                                    *
                                                </span>
                                                <?php }?>

                                                <?php if (($value['helpMessage'] != '') && isset($value['helpMessage'])) {;?>
                                                    <a href="javascript:void(0);" title="<?php echo $value['helpMessage']; ?>" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
                                                <?php
}?>
                                             <div>
                                                <?php
echo '<?php
                                                $' . $value['attributeName'] . 's=$this->modelbasic->getValues("' . $value['tableReference'] . '","' . $value['valueReference'] . ',' . $value['displayReference'] . '")->result_array();
                                                if(!empty($' . $value['attributeName'] . 's)){
                                                    foreach($' . $value['attributeName'] . 's as $key=>$' . $value['attributeName'] . '){
                                                        ?>
                                                        <div class="pretty p-icon p-curve checkbox">
                                                            <input class="form-control" type="checkbox" name="' . $value['attributeName'] . '[]" value="<?php echo $' . $value['attributeName'] . '["' . $value['valueReference'] . '"];?>" >
                                                            <div class="state p-success"><i class="icon fa fa-check"></i><label></label></div>
                                                        </div> <span><?php echo $' . $value['attributeName'] . '["' . $value['displayReference'] . '"];?></span> &nbsp;
                                                        <?php
                                                    }
                                                }?>';
				?>
                                             </div>
                                             </div>
                                         </div>
                                         <?php
}
		} else if ($value['dataType'] == 16) {
			if ($value['sourceType'] == 1) {
				$checkboxes = explode(",", $value['source']);
				?>
                                        <div class="<?php echo $value['attributeClass']; ?>">
                                            <div class="form-group">
                                             <label for="<?php echo $value['attributeName']; ?>">
                                                 <?php echo $value['displayName']; ?>
                                             </label>
                                             <?php if (!empty($value['validationRules']) && isset($value['validationRules']['required'])) {;?>

                                             <span class="text-danger">
                                                 *
                                             </span>
                                             <?php }?>

                                             <?php if (($value['helpMessage'] != '') && isset($value['helpMessage'])) {;?>
                                                 <a href="javascript:void(0);" title="<?php echo $value['helpMessage']; ?>" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
                                             <?php
}?>
                                             <div>
                                                <?php
foreach ($checkboxes as $checkbox) {
					?>
                                                    <div class="pretty p-default p-round">
                                                        <input type="radio" name="<?php echo $value['attributeName']; ?>" value="<?php echo $checkbox; ?>">
                                                        <div class="state p-success">
                                                            <label><?php echo $checkbox; ?></label>
                                                        </div>
                                                    </div>&nbsp;

                                                   <?php
}
				?>
                                             </div>
                                             </div>
                                         </div>
                                         <?php
} else if ($value['sourceType'] == 2) {
				?>
                                        <div class="<?php echo $value['attributeClass']; ?>">
                                            <div class="form-group">
                                             <label for="<?php echo $value['attributeName']; ?>">
                                                 <?php echo $value['displayName']; ?>
                                             </label>
                                             <?php if (!empty($value['validationRules']) && isset($value['validationRules']['required'])) {;?>

                                             <span class="text-danger">
                                                 *
                                             </span>
                                             <?php }?>
                                             <?php if (($value['helpMessage'] != '') && isset($value['helpMessage'])) {;?>
                                                 <a href="javascript:void(0);" title="<?php echo $value['helpMessage']; ?>" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
                                             <?php
}?>
                                             <div>
                                                <?php
echo '<?php
                                                $' . $value['attributeName'] . 's=$this->modelbasic->getValues("' . $value['tableReference'] . '","' . $value['valueReference'] . ',' . $value['displayReference'] . '")->result_array();
                                                if(!empty($' . $value['attributeName'] . 's)){
                                                    foreach($' . $value['attributeName'] . 's as $key=>$' . $value['attributeName'] . '){
                                                        ?>
                                                        <div class="pretty p-default p-round">
                                                            <input type="radio" name="' . $value['attributeName'] . '" value="<?php echo $' . $value['attributeName'] . '["' . $value['valueReference'] . '"];?>">
                                                            <div class="state p-success">
                                                                <label><?php echo $' . $value['attributeName'] . '["' . $value['displayReference'] . '"];?></label>
                                                            </div>
                                                        </div>&nbsp;
                                                        <?php
                                                    }
                                                }?>';
				?>
                                             </div>
                                             </div>
                                         </div>
                                         <?php
}
		} else if ($value['dataType'] == 18) {?>
                                 <div class="<?php echo $value['attributeClass']; ?>">
                                     <div class="form-group">
                                         <label for="<?php echo $value['attributeName']; ?>">
                                             <?php echo $value['displayName']; ?>

                                            <?php if (!empty($value['validationRules']) && isset($value['validationRules']['required'])) {;?>

                                            <span class="text-danger">
                                                *
                                            </span>
                                            <?php }?>

                                         </label>
                                         <?php if (($value['helpMessage'] != '') && isset($value['helpMessage'])) {;?>
                                             <a href="javascript:void(0);" title="<?php echo $value['helpMessage']; ?>" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
                                         <?php
}?>
                                         <div class="bootstrap-timepicker timepicker">
                                             <input id="timepicker1"  name="<?php echo $value['attributeName']; ?>" class="form-control" placeholder="select <?php echo $value['displayName']; ?>">
                                         </div>
                                     </div>

                                 </div>
                                 <?php
}
	}
}
?>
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
                <h5 class="modal-title">Bulk Import <?php echo $moduleName; ?></h5>
                <button aria-label="Close" class="close" data-dismiss="modal" type="button">
                    <span aria-hidden="true">
                        ×
                    </span>
                </button>
            </div>

            <div class="modal-body" style="background: #F2F4F8;">
                <?php
if (!empty($attributes)) {
	foreach ($attributes as $value) {
		if ($value['dataType'] == 14) {
			?>
                            <div class="bulk-images" style="background:#fff;margin-bottom: 20px;">
                                <div style="padding: 20px;">
                                    <div class="file-loading">
                                        <input id="bulkImageImporter" name="bulkImageImporter[]" type="file" multiple>
                                    </div>
                                </div>
                            </div>
                            <?php
break;
		} else {
			continue;
		}
	}
}
?>
                <form action="<?php echo '<?php echo base_url();?>'; ?><?php echo $moduleCode; ?>/all_multiselect_action/<?php echo $module_id; ?>" method="post" name="myform1" id="myexcelform" onsubmit="return validateBulkImportFile(this,1,this.submited);">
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
