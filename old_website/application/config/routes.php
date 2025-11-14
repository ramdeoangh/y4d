<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'home';
$route['admin'] = 'admin/auth';
$route['who_are_we'] = 'home/who_are_we';
$route['what_we_do'] = 'home/what_we_do';
$route['social_impact'] = 'home/social_impact';
$route['youth_empowerment'] = 'home/youth_empowerment';
$route['promoting_employability'] = 'home/promoting_employability';
$route['career_counselling'] = 'home/career_counselling';
$route['purpose'] = 'home/purpose';
$route['children_upliftment'] = 'home/children_upliftment';
$route['digitization'] = 'home/digitization';
$route['promoting'] = 'home/promoting';
$route['combating'] = 'home/combating';
$route['livelihood'] = 'home/livelihood';
$route['krishi_udoyg'] = 'home/krishi_udoyg';
$route['krishi_gurukul'] = 'home/krishi_gurukul';
$route['smridh_kisan'] = 'home/smridh_kisan';
$route['women_empowerment'] = 'home/women_empowerment';
$route['environmental'] = 'home/environmental';
$route['citizen_empowerment'] = 'home/citizen_empowerment';
$route['new_india_conclave'] = 'home/new_india_conclave';
$route['indis_first'] = 'home/indis_first';
$route['pillars_of_new_india'] = 'home/pillars_of_new_india';
$route['young_thinkers'] = 'home/young_thinkers';
$route['volunteer_engagement'] = 'home/volunteer_engagement';
$route['become_volunteer'] = 'home/become_volunteer';
$route['chapters'] = 'home/chapters';
$route['forCorporate'] = 'home/forCorporate';
$route['consultancyServices'] = 'home/consultancyServices';
$route['csrProjects'] = 'home/csrProjects';
$route['employee_engagement'] = 'home/employee_engagement';
$route['contact_us'] = 'home/contact_us';
$route['partnership'] = 'home/partnership';
$route['events'] = 'home/events';
$route['loadGallery'] = 'home/loadGallery';
$route['loadmore_gallery'] = 'home/loadmore_gallery';
$route['causes'] = 'home/causes';
$route['event_details'] = 'home/event_details';
$route['contact_us'] = 'home/contact_us';
$route['loadmore_homegallery'] = 'home/loadmore_homegallery';
/*$route['donate'] = 'razorpay';*/
$route['cause_details'] = 'home/cause_details';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
