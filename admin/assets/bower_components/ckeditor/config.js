/**
 * @license Copyright (c) 2003-2017, CKSource - Frederico Knabben. All rights reserved.
 * For licensing, see LICENSE.md or http://ckeditor.com/license
 */

CKEDITOR.editorConfig = function( config ) {

	// %REMOVE_START%
	// The configuration options below are needed when running CKEditor from source files.
	config.plugins = 'basicstyles,blockquote,button,toolbar,clipboard,panelbutton,panel,floatpanel,colorbutton,colordialog,templates,menu,contextmenu,copyformatting,resize,elementspath,enterkey,entities,popup,filebrowser,floatingspace,listblock,richcombo,font,forms,format,horizontalrule,htmlwriter,iframe,wysiwygarea,image,indent,indentblock,indentlist,justify,menubutton,link,list,liststyle,pastetext,pastefromword,preview,removeformat,showblocks,showborders,sourcearea,stylescombo,tab,undo,lineutils,widgetselection,widget,filetools,pastebase64,pasteFromGoogleDoc,pastefromexcel,onchange,numericinput,mediaembed,videoembed,oembed,wordcount,html5video,btgrid,maximize';
	config.skin = 'kama';
	config.toolbarCanCollapse = true;
	config.autoParagraph = false;

	// %REMOVE_END%

	// Define changes to default configuration here. For example:
	// config.language = 'fr';
	// config.uiColor = '#AADC6E';
	config.filebrowserBrowseUrl=base_url+"assets/bower_components/ckeditor/samples/filemanager/dialog.php?type=2&editor=ckeditor&fldr=";
	config.filebrowserUploadUrl=base_url+"assets/bower_components/ckeditor/samples/filemanager/dialog.php?type=2&editor=ckeditor&fldr=";
	config.filebrowserImageBrowseUrl=base_url+"assets/bower_components/ckeditor/samples/filemanager/dialog.php?type=1&editor=ckeditor&fldr=";
};
