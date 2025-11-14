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
$route['project_details/(.+)'] = 'home/project_details/$1';
$route['who_are_we'] = 'home/who_are_we';
$route['what_we_do'] = 'home/what_we_do';
$route['privacy-policy'] = 'home/privacy_policy';
$route['terms-and-conditions'] = 'home/terms_and_conditions';
$route['refund-policy'] = 'home/refund_policy';
$route['youth_empowerment'] = 'home/youth_empowerment';
$route['children_upliftment'] = 'home/children_upliftment';
$route['csr_partnerships'] = 'home/csr_partnerships';
$route['contact_us'] = 'home/contact_us';
$route['contact_us/(.+)'] = 'home/contact_us/$1';
$route['events'] = 'home/events';
$route['projects'] = 'home/projects';
$route['newsletters'] = 'home/newsletters';
$route['story_of_empowerment'] = 'home/story_of_empowerment';
$route['event_details/(.+)'] = 'home/event_details/$1';
$route['story_of_empowerment_details/(.+)'] = 'home/story_of_empowerment_details/$1';
$route['gallery'] = 'home/gallery';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;