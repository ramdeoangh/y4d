<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Home extends CI_Controller{
 	public function __construct(){
		parent::__construct();
	}
	public function index(){
		$data['widgets']=$this->modelbasic->getValues('widgets','Image,Text',array(),'result_array','','',array('WidgetsId','ASC'),'','','','','','WidgetsId',array(1,2,3,4));
		$data['banners']=$this->modelbasic->getValues('banner','Image',array('status'=>1),'result_array','','',array('OrderNumber','ASC'));
		$data['testimonials']=$this->modelbasic->getValues('testimonial','*',array('status'=>1),'result_array','','',array('TestimonialId','DESC'));
		$data['projects']=$this->modelbasic->getValues('projects','*',array('status'=>1,'Featured'=>1),'result_array','','',array('OrderNumber','ASC'));
		$data['partners']=$this->modelbasic->getValues('partner','*',array('status'=>1),'result_array','','',array('PartnerId','DESC'));
		$data['galleryImages']=$this->modelbasic->getValues('galleryimages','galleryimages.GalleryImagesId,galleryimages.Images,galleryimages.Description,gallery.GalleryId,gallery.GalleryName,gallerycategories.GalleryCategoriesId,gallerycategories.CategoryName',array('gallery.status'=>1,'galleryimages.GalleryId'=>29),'result_array',array(array("gallery","(gallery.GalleryId=galleryimages.GalleryId)"),array("gallerycategories","(gallerycategories.GalleryCategoriesId=gallery.Category)")),'',array('galleryimages.GalleryImagesId','DESC'));
		$data['gallerycategories']=$this->modelbasic->getValues('gallerycategories','GalleryCategoriesId,CategoryName',array('status'=>1),'result_array','','',array('GalleryCategoriesId','DESC'));
		$this->load->view('home_view',$data);
	}
	public function project_details($ProjectsId=''){
		if($ProjectsId==1){
			$this->load->view('book_for_all_view');
		}else{
		$data['project_details']=$this->modelbasic->getValues('projects','*',array('ProjectsId'=>$ProjectsId),'result_array');
		$data['projectImages']=$this->modelbasic->getValues('projectsimages','Images',array('ProjectsId'=>$ProjectsId),'result_array','','',array('ProjectsImagesId','ASC'));
		$this->load->view('project_details_view',$data);
		}
	}
	public function who_are_we(){
		$data['widgets']=$this->modelbasic->getValues('widgets','Image,Text',array(),'result_array','','',array('WidgetsId','ASC'),'','','','','','WidgetsId',array(7,8,9,10,11,12,41));	
		$data['accountsData']=$this->modelbasic->getValues('accounting','*',array('status'=>1),'result_array','','',array('OrderNumber','ASC'));	
		$data['awards']=$this->modelbasic->getValues('awards','AwardName,Image',array('status'=>1),'result_array','','',array('AwardsId','DESC'));	
		$data['advisors']=$this->modelbasic->getValues('advisors','FullName,Designation,Image',array('status'=>1),'result_array','','',array('AdvisorsId ','ASC'));	
		$this->load->view('who_are_we_view',$data);
	}
	public function what_we_do(){
		$data['widgets']=$this->modelbasic->getValues('widgets','Image,Text',array(),'result_array','','',array('WidgetsId','ASC'),'','','','','','WidgetsId',array(1,2,3,13));
		$this->load->view('what_we_do_view',$data);
	}
	public function privacy_policy(){
		$this->load->view('privacy_policy_view');
	}
	public function terms_and_conditions(){
		$this->load->view('terms_and_conditions_view');
	}
	public function refund_policy(){
		$this->load->view('refund_policy_view');
	}
	public function youth_empowerment(){
		$data['widgets']=$this->modelbasic->getValues('widgets','Image,Text',array(),'result_array','','',array('WidgetsId','ASC'),'','','','','','WidgetsId',array(18,19,20,21,22,23));
		$data['galleryImages']=$this->modelbasic->getValues('galleryimages','galleryimages.GalleryImagesId,galleryimages.Images,galleryimages.Description,gallery.GalleryId,gallery.GalleryName,gallerycategories.GalleryCategoriesId,gallerycategories.CategoryName',array('gallery.status'=>1,'gallerycategories.CategoryName'=>'Youth Empowerment'),'result_array',array(array("gallery","(gallery.GalleryId=galleryimages.GalleryId)"),array("gallerycategories","(gallerycategories.GalleryCategoriesId=gallery.Category)")),'',array('galleryimages.GalleryImagesId','DESC'));
		$projectVal=$this->modelbasic->getValue('widgets','Text',array('WidgetsId'=>39));
		$projectVal=explode(",",$projectVal);
		$projectVal=join(",",$projectVal);
		if($projectVal !=''){
			$data['projects']=$this->modelbasic->getValues('projects','*','`status` = 1 AND `ProjectsId` IN('.$projectVal.')','result_array','','',array('OrderNumber','ASC'));
		}else{
			$data['projects']=array();
		}
		$this->load->view('youth_empowerment_view',$data);
	}	
	public function children_upliftment(){
		$data['widgets']=$this->modelbasic->getValues('widgets','Image,Text',array(),'result_array','','',array('WidgetsId','ASC'),'','','','','','WidgetsId',array(14,15,16,17));
		$data['galleryImages']=$this->modelbasic->getValues('galleryimages','galleryimages.GalleryImagesId,galleryimages.Images,galleryimages.Description,gallery.GalleryId,gallery.GalleryName,gallerycategories.GalleryCategoriesId,gallerycategories.CategoryName',array('gallery.status'=>1,'gallerycategories.CategoryName'=>'Children Upliftment'),'result_array',array(array("gallery","(gallery.GalleryId=galleryimages.GalleryId)"),array("gallerycategories","(gallerycategories.GalleryCategoriesId=gallery.Category)")),'',array('galleryimages.GalleryImagesId','DESC'));
		$projectVal=$this->modelbasic->getValue('widgets','Text',array('WidgetsId'=>38));
		$projectVal=explode(",",$projectVal);
		$projectVal=join(",",$projectVal);
		if($projectVal !=''){
			$data['projects']=$this->modelbasic->getValues('projects','*','`status` = 1 AND `ProjectsId` IN('.$projectVal.')','result_array','','',array('OrderNumber','ASC'));
		}else{
			$data['projects']=array();
		}
		$this->load->view('children_upliftment_view',$data);
	}
	public function csr_partnerships(){
		$data['widgets']=$this->modelbasic->getValues('widgets','Image,Text',array(),'result_array','','',array('WidgetsId','ASC'),'','','','','','WidgetsId',array(24,25,26,27,28,29));
		$data['galleryImages']=$this->modelbasic->getValues('galleryimages','galleryimages.GalleryImagesId,galleryimages.Images,galleryimages.Description,gallery.GalleryId,gallery.GalleryName,gallerycategories.GalleryCategoriesId,gallerycategories.CategoryName',array('gallery.status'=>1,'gallerycategories.CategoryName'=>'CSR Partnerships'),'result_array',array(array("gallery","(gallery.GalleryId=galleryimages.GalleryId)"),array("gallerycategories","(gallerycategories.GalleryCategoriesId=gallery.Category)")),'',array('galleryimages.GalleryImagesId','DESC'));
		$projectVal=$this->modelbasic->getValue('widgets','Text',array('WidgetsId'=>40));
		$projectVal=explode(",",$projectVal);
		$projectVal=join(",",$projectVal);
		if($projectVal !=''){
			$data['projects']=$this->modelbasic->getValues('projects','*','`status` = 1 AND `ProjectsId` IN('.$projectVal.')','result_array','','',array('OrderNumber','ASC'));
		}else{
			$data['projects']=array();
		}
		$this->load->view('csr_partnerships_view',$data);
	}
	public function contact_us($subjectId=''){
		$data['widgets']=$this->modelbasic->getValues('widgets','Image,Text',array(),'result_array','','',array('WidgetsId','ASC'),'','','','','','WidgetsId',array(30,31,32));
		$data['contactussubjects']=$this->modelbasic->getValues('contactussubjects','ContactUsSubjectsId,Subject',array('status'=>1),'result_array','','',array('ContactUsSubjectsId','DESC'));
		$data['subjectId']=$subjectId;
		$this->load->view('contact_us_view',$data);
	}
	public function events(){
		$data['events']=$this->modelbasic->getValues('events','*',array('status'=>1),'result_array','','',array('OrderNumber','ASC'));
		$this->load->view('events_view',$data);
	}
	public function projects(){
		$data['projects']=$this->modelbasic->getValues('projects','*',array('status'=>1),'result_array','','',array('OrderNumber','ASC'));
		$this->load->view('projects_view',$data);
	}
	public function newsletters(){
		$data['newsletters']=$this->modelbasic->getValues('newsletter','*',array('status'=>1),'result_array','','',array('OrderNumber','ASC'));
		$this->load->view('newsletter_view',$data);
	}
	public function event_details($EventsId=''){
		$data['event_details']=$this->modelbasic->getValues('events','*',array('EventsId'=>$EventsId),'result_array');
		$data['eventImages']=$this->modelbasic->getValues('eventsimages','Images',array('EventsId'=>$EventsId),'result_array','','',array('EventsImagesId','ASC'));
		$this->load->view('event_details_view',$data);
	}	
	public function story_of_empowerment_details($SuccessStoryId=''){
		$data['successStory_details']=$this->modelbasic->getValues('successstory','*',array('SuccessStoryId'=>$SuccessStoryId),'result_array');
		$data['successStoryImages']=$this->modelbasic->getValues('successstorypreviewimages','PreviewImages',array('SuccessStoryId'=>$SuccessStoryId),'result_array','','',array('SuccessStoryPreviewImagesId','ASC'));
		$YouTubeVideosArr=$this->modelbasic->getValue('successstory','YouTubeVideos',array('SuccessStoryId'=>$SuccessStoryId));
		$YouTubeVideosArr=explode(",",str_replace("https://youtu.be/","",$YouTubeVideosArr));
		$data['videoArr']=array();
		if(!empty($YouTubeVideosArr)){
		    foreach($YouTubeVideosArr as $singleVideo){
		        $data['videoArr'][]='https://www.youtube.com/embed/'.$singleVideo;
		    }
		}
		$this->load->view('success_story_details_view',$data);
	}	
	public function story_of_empowerment(){
		$data['successStories']=$this->modelbasic->getValues('successstory','*',array('status'=>1),'result_array','','',array('OrderNumber','ASC'));
		$this->load->view('success_story_view',$data);
	}	
	public function gallery()	{
		$data['galleryImages']=$this->modelbasic->getValues('galleryimages','galleryimages.GalleryImagesId,galleryimages.Images,galleryimages.Description,gallery.GalleryId,gallery.GalleryName,gallerycategories.GalleryCategoriesId,gallerycategories.CategoryName',array('gallery.status'=>1),'result_array',array(array("gallery","(gallery.GalleryId=galleryimages.GalleryId)"),array("gallerycategories","(gallerycategories.GalleryCategoriesId=gallery.Category)")),'',array('galleryimages.GalleryImagesId','DESC'));
		$data['gallerycategories']=$this->modelbasic->getValues('gallerycategories','GalleryCategoriesId,CategoryName',array('status'=>1),'result_array','','',array('GalleryCategoriesId','DESC'));
		$this->load->view('gallery_view',$data);
	}
}