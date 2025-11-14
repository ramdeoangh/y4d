<div class="content-panel-toggler"><i class="os-icon os-icon-grid-squares-22"></i><span>Sidebar</span></div>
<div class="content-i">
	<div class="content-box">
		<div class="element-wrapper">
			<div class="controls-above-table element-header">
			    <div class="row">
			        <div class="col-5 col-lg-7">
			            <h6>CRUD</h6>
			        </div>
			        <div class="col-7 col-lg-5" style="text-align: right"><!-- <a href="#" class="btn btn-sm btn-success"><i class="os-icon os-icon-ui-44"></i><span>Upload CSV</span></a> --><a href="javascript:void(0);" onclick="addNewModule();" class="btn btn-sm btn-primary"><i class="os-icon os-icon-ui-22"></i><span>Add Module</span></a>
			        </div>
			    </div>
			</div>

			<div class="element-box-tp">

				<form action="<?php
echo base_url();
?>crud/multiselect_action" method="post" name="myform" id="myform" onsubmit="return validateForm();">
				<div class="table-responsive">

					<table class="table table-padded" width="100%" id="crud_table">						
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
						<select class="form-control select2" name="listaction" id="listaction" style="margin-left: 10px;position: relative">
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
						<input type="submit" name="submit" value="Go" class="btn btn-primary" style="padding:9px 15px;margin-left: -13px;margin-top: 1px;">
					</div>
				</div>
			</form>
		</div>
	</div>
	<!--END - Recent Ticket Comments-->
</div>
<div aria-hidden="true" class="crud-cu-module modal fade animated show-on-load" role="dialog" >
	<div class="modal-dialog modal-centered modal-full" role="document">
		<div class="modal-content">
			<div class="modal-header faded"><h5 id="modalLabel" class="modal-title">CRUD</h5><button type="button" data-dismiss="modal" class="close" aria-label="Close"><span aria-hidden="true"> ×</span></button></div>
			<div class="modal-body">
				<form id="crudModule" data-moduleid="0" method="post" action="<?php
echo base_url();
?>curd/addEdit">
				<div class="steps-w">
					<div class="step-triggers"><a class="step-trigger active" href="#stepContent1">Details</a><a class="step-trigger" href="#stepContent2">Attributes</a><a class="step-trigger" href="#stepContent3">Display Preference</a><a class="step-trigger" href="#stepContent4">Permissions</a></div>
					<div class="step-contents">
						<div class="step-content active" id="stepContent1">
							<div class="row">
								<div class="col-sm-6">
									<div class="form-group">
										<label for="moduleName"> Module Name</label> <span class="text-danger">*</span> <a href="javascript:void(0);" title="Display name for this module" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
										<input id="moduleName" name="moduleName" class="form-control" placeholder="Module Name" type="text">
									</div>
								</div>
								<div class="col-sm-1">
									<div class="form-group">
										<label for="bootstrap-theme"> Icon</label>
										<span class="text-danger">*</span><a href="javascript:void(0);" title="Icon used for this module" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
										<input type="text" id="bootstrap-theme" class="form-control" name="moduleIcon" />
									</div>
								</div>
								<div class="col-sm-5">
									<div class="form-group">
										<label for="moduleCode">Module Code</label>
										<a href="javascript:void(0);" title="Unique module code" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
										<input class="form-control" placeholder="Auto Generated" type="text" id="moduleCode" name="moduleCode">
									</div>
								</div>
							</div>
							<div class="form-group">
								<label for="moduleDescription"> Description</label>
								<a href="javascript:void(0);" title="Description of the module" data-toggle="tooltip" data-placement="right" class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
								<textarea id="moduleDescription" class="form-control" rows="3" name="moduleDescription"></textarea>
							</div>
							<div class="form-buttons-w text-right"><button class="btn btn-primary step-trigger-btn ladda-button" href="#stepContent2"> Continue</button></div>
						</div>
						<div class="step-content" id="stepContent2">
							<div class="pipelines-w">
								<div class="row">
									<div class="col-md-7">
										<div class="row">
											<div class="col-md-6 col-sm-12">
												<div class="pipeline white available_attributes">
													<div class="pipeline-header">
														<h5 class="pipeline-name">Available Attribute</h5>
													</div>
													<input type="text" id="available_search" class="form-control form-control-sm rounded bright search-control" placeholder="Search available attribute">
													<div class="pipeline-body">
														<?php
if (!empty($global_attribute)) {
	foreach ($global_attribute as $attribute) {
		?>
																<div class="pipeline-item" data-id="" data-globalid="<?php
echo $attribute['attribute_id'];
		?>">
																<div class="pi-controls">
																	<div class="pi-settings os-dropdown-trigger"><i class="os-icon os-icon-ui-46"></i>
																		<div class="os-dropdown">
																			<div class="icon-w"><i class="os-icon os-icon-ui-46"></i></div>
																			<ul>
																				<li><a href="javascript:void(0);" onclick="editAttribute(event)"><i class="os-icon os-icon-ui-49"></i><span>Edit Record</span></a></li>
																				<li><a onclick="deleteItem(event)" href="#"><i class="os-icon os-icon-ui-15"></i><span>Remove Item</span></a></li>
																			</ul>
																		</div>
																	</div>
																</div>
																<div class="pi-body">
																	<div class="pi-info">
																		<div class="h6 pi-name"><?php
echo $attribute['displayName'];
		?></div>
																	</div>
																</div>
															</div>
															<?php
}
}
?>
												</div>
											</div>
										</div>
										<div class="col-md-6 col-sm-12">
											<div class="pipeline white selected_attributes" id="all_attribute">
												<div class="pipeline-header">
													<h5 class="pipeline-name">Selected Attribute</h5>
												</div>
												<input type="text" id="selected_search" class="form-control form-control-sm rounded bright search-control" placeholder="Search selected attribute">
												<div class="pipeline-body">
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-5 col-sm-12">
									<div class="element-box pipeline white">
										<a class="btn btn-primary" href="javascript:void(0);" onclick="addAttribute();" style="float:right;display: none;" id="add-attribute-btn">
											<i class="os-icon os-icon-plus-circle"></i>
											<span>Add Attribute</span>
										</a>
										<h5 class="form-header" id="add-attribute">Add Attribute</h5>
										<div class="form-group" id="attributeName">
											<label for=""> Name</label>
											<input id="attributeNameField" class="form-control" placeholder="" type="text" name="attributeName">
										</div>

										<div class="form-group" id="displayName">
											<label for=""> Display Name</label> <span class="text-danger">*</span>
											<input name="displayName" class="form-control" placeholder="" type="text">
										</div>
										<div class="form-group" id="dataType">
											<label for=""> Data Type</label> <span class="text-danger">*</span>
											<select class="form-control" name="dataType">
												<option value="">Select data type</option>
												<?php
if (!empty($data_types)) {
	foreach ($data_types as $data_type) {
		echo '<option value="' . $data_type['id'] . '">' . $data_type['type'] . '</option>';
	}
}
;?>

											</select>
										</div>
										<div class="form-group" id="sourceType">
											<div class="row">
												<div class="col-md-6">
													<div class="pretty p-default p-round">
												        <input type="radio" name="sourceType" value="1">
												        <div class="state p-success">
												            <label>Custom Values</label>
												        </div>
												    </div>
												</div>
												<div class="col-md-6">
													<div class="pretty p-default p-round">
												        <input type="radio" name="sourceType" value="2">
												        <div class="state p-success">
												            <label>Table Reference</label>
												        </div>
												    </div>
												</div>
											</div>
										</div>
										<div class="form-group" id="source">
											<label for="">Enter Custom Values</label> <span class="text-danger">*</span>
											<input id="tags-input" name="source" class="form-control " placeholder="Enter custom values." type="text" data-role="tagsinput">
										</div>
										<div class="form-group" id="selectChoice">
										</div>
										<div class="form-group" id="autoType">
											<label for=""> Type of Auto</label>
											<select class="form-control" name="autoType" onchange="showHideOptions(9);">
												<option value="0">Select Auto Type</option>
												<option value="1" selected="selected">Numeric</option>
												<option value="2">Alphanumeric</option>
											</select>
										</div>
										<div class="form-group" id="autoFormat">
											<label for=""> Format for Auto</label> <a href="javascript:void(0);" data-toggle="tooltip" data-placement="right" data-original-title="Format can be defined with combination of system keywords & any other string. System supports 2 key words: {Entity} and {Id}. For example, format can be Unichronic-{Entity}-{Id}." class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
											<input name="autoFormat" class="form-control" placeholder="" type="text">
										</div>
										<div class="form-group" id="currency">
											<label for=""> Select Currency</label> <span class="text-danger">*</span>
											<input name="currency" disabled="disabled" class="form-control" placeholder="Click here for currency selection." type="text">
										</div>
										<div class="form-group" id="totalLength">
											<label for=""> Total Length</label> <span class="text-danger">*</span>
											<input name="totalLength" class="form-control" placeholder="" type="text">
										</div>
										<div class="form-group" id="noOfDecimals">
											<label for=""> Number of Decimals</label> <span class="text-danger">*</span>
											<input name="noOfDecimals" class="form-control" placeholder="" type="text">
										</div>

										<div class="form-group" id="FileSelection">
											<div class="row">
												<div class="col-md-6">
													<div class="pretty p-default p-round">
													       <input type="radio" name="fileSelectionType" value="1">
													       <div class="state p-success-o">
													           <label>Single File</label>
													       </div>
													</div>
												</div>
												<div class="col-md-6">
													<div class="pretty p-default p-round">
													       <input type="radio" name="fileSelectionType" value="2">
													       <div class="state p-success-o">
													           <label>Multiple Files</label>
													       </div>
													</div>
												</div>
											</div>
										</div>
										<div class="form-group" id="createThumb">
											<div class="row">
												<div class="col-md-12">
													<label for="">Create Thumb</label>
												</div>
												<div class="col-md-6">
													<div class="pretty p-default p-round">
													       <input type="radio" name="createThumb" value="1">
													       <div class="state p-success-o">
													           <label>Yes</label>
													       </div>
													</div>
												</div>
												<div class="col-md-6">
													<div class="pretty p-default p-round">
													       <input type="radio" name="createThumb" value="0" checked="checked">
													       <div class="state p-success-o">
													           <label>No</label>
													       </div>
													</div>
												</div>
											</div>
										</div>
										<div class="form-group" id="ThumbConfig">
											<div class="row">
												<div class="col-md-6">
													<label for="">Thumb Width <span class="text-danger"> *</span></label>
													<input type="text" name="thumbWidth" placeholder="Enter width in pixel" class="form-control">
												</div>
												<div class="col-md-6">
													<label for="">Thumb Height <span class="text-danger"> *</span></label>
													<input type="text" name="thumbHeight" placeholder="Enter height in pixel" class="form-control">
												</div>
											</div>
										</div>
										<div class="selectReference">
											<div class="row" id="tableReference">
												<div class="col-md-12">
													<div class="form-group">
														<label for="">Table reference</label><span class="text-danger"> *</span>
														<select class="form-control" name="tableReference">
														</select>
													</div>
												</div>
											</div>
											<div class="row" id="fieldReference">
												<div class="col-md-6">
													<div class="form-group">
														<label for="">Value reference</label> <span class="text-danger">*</span>
														<select class="form-control" name="valueReference">
														</select>
													</div>
												</div>
												<div class="col-md-6">
													<div class="form-group">
														<label for="">Display reference</label> <span class="text-danger">*</span>
														<select class="form-control" name="displayReference">
														</select>
													</div>
												</div>
											</div>
										</div>
										<div class="form-group" id="validation_rules">
											<label for=""> Validation</label>
											<select class="form-control" data-placeholder="Select validation rules" id="validations" multiple name="validation[]">
											</select>
										</div>
										<div id="validation_definations">
											<div class="form-group form-inline" id="max_length" style="display:none;">
												<label class="col-form-label col-sm-4" for="">Max Length</label>
												<input class="form-control col-sm-8" placeholder="Max length" type="number" name="max_length">
												<span class="trash-rule" onclick="removeRule('Max Length');"><i class="os-icon os-icon-ui-15"></i></span>
											</div>
											<div class="form-group form-inline" id="min_length" style="display:none;">
												<label class="col-form-label col-sm-4" for="">Min Length</label>
												<input class="form-control col-sm-8" placeholder="Min length" type="number" name="min_length">
												<span class="trash-rule" onclick="removeRule('Min Length');"><i class="os-icon os-icon-ui-15"></i></span>
											</div>
											<div class="form-group form-inline" id="exact_length" style="display:none;">
												<label class="col-form-label col-sm-4" for="">Exact Length</label>
												<input class="form-control col-sm-8" placeholder="Exact length" type="number" name="exact_length">
												<span class="trash-rule" onclick="removeRule('Exact Length');"><i class="os-icon os-icon-ui-15"></i></span>
											</div>
											<div class="form-group form-inline" id="less_than" style="display:none;">
												<label class="col-form-label col-sm-4" for="">Less Than</label>
												<input class="form-control col-sm-8" placeholder="Less Than" type="number" name="less_than">
												<span class="trash-rule" onclick="removeRule('Less Than');"><i class="os-icon os-icon-ui-15"></i></span>
											</div>
											<div class="form-group form-inline" id="less_than_equal_to" style="display:none;">
												<label class="col-form-label col-sm-4" for="">Less Than Equal To</label>
												<input class="form-control col-sm-8" placeholder="Less Than Equal To" type="number" name="less_than_equal_to">
												<span class="trash-rule" onclick="removeRule('Less Than Equal To');"><i class="os-icon os-icon-ui-15"></i></span>
											</div>
											<div class="form-group form-inline" id="greater_than" style="display:none;">
												<label class="col-form-label col-sm-4" for="">Greater Than</label>
												<input class="form-control col-sm-8" placeholder="Greater Than" type="number" name="greater_than">
												<span class="trash-rule" onclick="removeRule('Greater Than');"><i class="os-icon os-icon-ui-15"></i></span>
											</div>
											<div class="form-group form-inline" id="greater_than_equal_to" style="display:none;">
												<label class="col-form-label col-sm-4" for="">Greater Than Equal To</label>
												<input class="form-control col-sm-8" placeholder="Greater Than Equal To" type="number" name="greater_than_equal_to">
												<span class="trash-rule" onclick="removeRule('Greater Than Equal To');"><i class="os-icon os-icon-ui-15"></i></span>
											</div>
											<div class="form-group form-inline" id="regex_match" style="display:none;">
												<label class="col-form-label col-sm-4" for="">Regular Expression</label>
												<input class="form-control col-sm-8" placeholder="Regular Expression" type="text" name="regex_match">
												<span class="trash-rule" onclick="removeRule('Regular Expression');"><i class="os-icon os-icon-ui-15"></i></span>
											</div>
											<div class="form-group form-inline" id="matches" style="display:none;">
												<label class="col-form-label col-sm-4" for="">Matches</label>
												<select class="form-control col-sm-8" name="matches">
												</select>
												<span class="trash-rule" onclick="removeRule('Matches');"><i class="os-icon os-icon-ui-15"></i></span>
											</div>
											<div class="form-group form-inline" id="differs" style="display:none;">
												<label class="col-form-label col-sm-4" for="">Differs</label>
												<select class="form-control col-sm-8" name="differs">
												</select>
												<span class="trash-rule" onclick="removeRule('Differs');"><i class="os-icon os-icon-ui-15"></i></span>
											</div>
											<div class="form-group form-inline" id="is_unique" style="display:none;">
												<label class="col-form-label col-sm-4" for="">Is Unique</label>
												<select class="form-control col-sm-8" name="is_unique">
												</select>
												<span class="trash-rule" onclick="removeRule('Is Unique');"><i class="os-icon os-icon-ui-15"></i></span>
											</div>
											<div class="form-group form-inline" id="in_list" style="display:none;">
												<label class="col-form-label col-sm-4" for="">In List</label>
												<input class="form-control col-sm-8" placeholder="In List e.g. red,blue,green" type="text" name="in_list">
												<span class="trash-rule" onclick="removeRule('In List');"><i class="os-icon os-icon-ui-15"></i></span>
											</div>
											<div class="form-group form-inline" id="allowed_extensions" style="display:none;">
												<label class="col-form-label col-sm-4" for="">Allowed Extensions</label>
												<input class="form-control col-sm-8" placeholder="Allowed Extensions e.g. png,jpg,jpeg,gif" id="tags-input-upload" type="text" name="allowed_extensions" value="" data-role="tagsinput">
												<span class="trash-rule" onclick="removeRule('Allowed Extensions');"><i class="os-icon os-icon-ui-15"></i></span>
											</div>
											<div class="form-group form-inline" id="max_width" style="display:none;">
												<label class="col-form-label col-sm-4" for="">Max Width</label>
												<input class="form-control col-sm-8" placeholder="Max width in px e.g. 600" type="text" name="max_width">
												<span class="trash-rule" onclick="removeRule('Max Width');"><i class="os-icon os-icon-ui-15"></i></span>
											</div>
											<div class="form-group form-inline" id="max_height" style="display:none;">
												<label class="col-form-label col-sm-4" for="">Max Height</label>
												<input class="form-control col-sm-8" placeholder="Max Height in px e.g. 600" type="text" name="max_height">
												<span class="trash-rule" onclick="removeRule('Max Height');"><i class="os-icon os-icon-ui-15"></i></span>
											</div>
											<div class="form-group form-inline" id="max_size" style="display:none;">
												<label class="col-form-label col-sm-4" for="">Max Size</label>
												<input class="form-control col-sm-8" placeholder="Max Size in MB e.g. 3" type="text" name="max_size">
												<span class="trash-rule" onclick="removeRule('Max Size');"><i class="os-icon os-icon-ui-15"></i></span>
											</div>
										</div>
										<div class="form-group" id="helpMessage">
											<label for=""> Help Message</label>
											<input name="helpMessage" class="form-control" placeholder="Help Message of Attribute" type="text">
										</div>
										<div class="form-group" id="defaultValue">
											<label for=""> Default Value</label>
											<input name="defaultValue" class="form-control" placeholder="Default value" type="text">
										</div>
										<div class="row">
											<div class="col-sm-4 col-md-3" id="isSortable">
												<div class="form-group">
													<label for=""> Is Sortable</label> <a href="javascript:void(0);" data-toggle="tooltip" data-placement="right" data-original-title="Values will be sortable in table." class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
													<input data-on-color="success" data-off-color="danger" data-setSizeClass="switch-mini" type="checkbox" name="isSortable" checked>
												</div>
											</div>

											<div class="col-sm-4 col-md-3" id="isEditable">
												<div class="form-group">
													<label for=""> Is Editable</label> <a href="javascript:void(0);" data-toggle="tooltip" data-placement="right" data-original-title="Make attribute value editable." class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
													<input data-on-color="success" data-off-color="danger" type="checkbox" name="isEditable" checked>
												</div>
											</div>
											<div class="col-sm-4 col-md-3" id="isSearchable">
												<div class="form-group">
													<label for=""> Is Searchable</label> <a href="javascript:void(0);" data-toggle="tooltip" data-placement="right" data-original-title="Make attribute available during search." class="text-primary"> <i class="os-icon os-icon-info"></i> </a>
													<input data-on-color="success" data-off-color="danger" type="checkbox" name="isSearchable" checked>
												</div>
											</div>
										</div>
										<div class="form-buttons-w">
											<button class="btn btn-primary" style="text-align: right;" data-id="" data-globalid='' id="submitForm"> Submit</button>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-buttons-w text-right"><a class="btn btn-primary step-trigger-btn" href="#stepContent3"> Continue</a></div>
						<!--   <div class="form-buttons-w text-right"><a class="btn btn-primary step-trigger-btn" href="javascript:void(0);" onclick="saveAllModuleAttribute()"> Continue</a></div> -->
					</div>
					<div class="step-content" id="stepContent3">
						<div class="pipelines-w">
							<div class="row">
								<div class="col-md-6 view-display-preferences">
									<!-- <div class="row">
										<div class="col-md-6 col-sm-12">
											<div class="pipeline white view_remaining_attributes">
												<div class="pipeline-header">
													<h5 class="pipeline-name">Remaining Attributes</h5>
												</div>
												<input type="text" id="view_remaining_search" class="form-control form-control-sm rounded bright search-control" placeholder="Search remaining attribute">
												<div class="pipeline-body" id="View_remain_Attributes">
												</div>
											</div>
										</div>
										<div class="col-md-6 col-sm-12">
											<div class="pipeline white view_selected_attribute">
												<div class="pipeline-header">
													<h5 class="pipeline-name">View Attributes</h5>
												</div>
												<input type="text" id="view_selected_search" class="form-control form-control-sm rounded bright search-control" placeholder="Search selected attribute">
												<div class="pipeline-body" id="ViewAttribute">
												</div>
											</div>
										</div>
									</div> -->
									<div class="pipeline white form_display_attribute">
										<div class="pipeline-header">
											<h5 class="pipeline-name">Form Display</h5>
										</div>
										<div class="pipeline-body">
											<div class="container" id="main">
											  <div class="row" id="formDisplayAttribute">

											  </div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-6 table-display-preferences">
									<div class="row">
										<div class="col-md-6 col-sm-12">
											<div class="pipeline white datatable_remaining_attributes">
												<div class="pipeline-header">
													<h5 class="pipeline-name">Remaining</h5>
												</div>
												<input type="text" id="datatable_remaining_search" class="form-control form-control-sm rounded bright search-control" placeholder="Search remaining attribute">
												<div class="pipeline-body" id="datatable_remain_Attributes">
												</div>
											</div>
										</div>
										<div class="col-md-6 col-sm-12">
											<div class="pipeline white datatable_selected_attribute">
												<div class="pipeline-header">
													<h5 class="pipeline-name">Data Table Attributes</h5>
												</div>
												<input type="text" id="datatable_selected_search" class="form-control form-control-sm rounded bright search-control" placeholder="Search selected attribute">
												<div class="pipeline-body" id="DatatableAttribute">
												</div>
											</div>
										</div>
									</div>
								</div>

							</div>
						</div>
						<!-- <div class="form-buttons-w text-right"><a class="btn btn-primary step-trigger-btn" href="javascript:void(0);" onclick="saveDatatableAttributes()"> Continue</a></div> -->
						<div class="form-buttons-w text-right"><a class="btn btn-primary step-trigger-btn" href="#stepContent4"> Continue</a></div>
					</div>
					<div class="step-content permissions" id="stepContent4">
						<div class="support-index">
							<div class="support-tickets" style="display:block;flex: none;width: 100%;margin-top:12px">
								<div class="support-tickets-header">
									<div class="tickets-filter" style="margin-bottom: 0px;border:none;">
										<div class="form-group mr-3 col-3">
											<label class="d-none d-md-inline-block mr-2">Permission By</label>
											<select class="form-control-sm" id="filterBy">
												<option value="1">User</option>
												<option value="2">Role</option><!--
												<option value="3">Group</option> -->
											</select>
										</div>
										<div class="form-group col-9">
											<div class="tickets-control" style="border: none; margin-bottom: 0px; padding-bottom: 0px;">
												<div class="element-search">
													<input id="searchString" placeholder="Search" type="text">
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="onboarding-slider-w">
							<!--  slides will be dynamically get added here-->
						</div>
						<div class="form-buttons-w text-right">
							<a class="btn btn-danger step-trigger-btn" href="javascript:void(0);" onclick="saveDraft(1);"> draft</a>
							<button class="btn btn-success" id="publish">Publish</button>
						</div>
					</div>
				</div>
			</div>
		</form>
	</div>
</div>
</div>
</div>
<div aria-hidden="true" class="search-cu-module modal fade animated" id="onboardingSlideModal" role="dialog" >
	<div class="modal-dialog modal-lg modal-centered" role="document">
		<div class="modal-content text-center">
			<div class="element-wrapper compact pt-4 pb-0">
				<h6 class="element-header pb-4 mb-0">Set Permissions</h6>
			</div>
			<div class="support-index">
				<div class="support-tickets" style="display:block;flex: none;width: 100%;margin-top:12px">
					<div class="support-tickets-header">
						<div class="tickets-filter" style="margin-bottom: 0px;border:none;">
							<div class="form-group mr-3 col-3">
								<label class="d-none d-md-inline-block mr-2">Permission By</label>
								<select class="form-control-sm" id="filterBy">
									<option value="1">User</option>
									<option value="2">Role</option>
									<option value="3">Group</option>
								</select>
							</div>
							<div class="form-group col-9">
								<div class="tickets-control" style="border: none; margin-bottom: 0px; padding-bottom: 0px;">
									<div class="element-search">
										<input id="searchString" placeholder="Search" type="text">
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="onboarding-slider-w">
				<!--  slides will be dynamically get added here-->
			</div>
		</div>
	</div>
</div>
</div>
