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
$route['default_controller'] = 'login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['login'] = "login/admin_login/$0";
$route['logout'] = "login/logout/$0";

$route['dashboard'] = "dashboard/index/$0";

#Abstracts
$route['abstracts'] = "abstracts/index/$0";
$route['abstracts/details/(:num)'] = "abstracts/details/$1";

$route['abstracts/filter-search'] = "abstracts/filtered_search/$0";
$route['abstracts/search/(.+)/(.+)/(.+)/(.+)'] = "abstracts/search/$1/$2/$3/$4";

$route['abstracts/downloads'] = "abstracts/downloads/$0";
$route['abstracts/downloads-filter-search'] = "abstracts/downloads_filtered_search/$0";
$route['abstracts/downloads-search/(.+)/(.+)/(.+)/(.+)'] = "abstracts/downloads_search/$1/$2/$3/$4/$5/$6";
$route['abstracts/process-downloads'] = "abstracts/process_downloads/$0";

#Members
$route['members'] = 'members/index/$0';
$route['member/add'] = 'members/add/$0';
$route['member/edit/(:num)'] = 'members/edit/$1';
$route['member/delete/(:num)'] = 'members/delete/$1';
$route['members/full-list'] = 'members/fullist';
$route['members/recent-50'] = 'members/recent50';
$route['members/recent-200'] = 'members/recent200';
$route['members/recent-500'] = 'members/recent500';
$route['members/recent-800'] = 'members/recent800';
$route['members/list-a-to-d'] = 'members/letter_atod';
$route['members/list-e-to-o'] = 'members/letter_etoo';
$route['members/list-p-to-z'] = 'members/letter_ptoz';
$route['members/letter/([a-zA-Z])'] = 'members/by_letter/$1';
$route['members/search'] = 'members/search';
$route['members/type/(:num)'] = 'members/by_type/$1';
$route['members/change-membership'] = 'members/change_membership';
$route['members/datatable'] = 'members/datatable';

#Payment Manager
$route['payments'] = "payments/index/$0";
$route['payments/details/(:num)'] = "payments/details/$1";
$route['payments/status/(:num)'] = "payments/status/$1";
$route['payments/delete/(:num)'] = "payments/delete/$1";
$route['payments/full-list'] = 'payments/fulllist';
$route['payments/recent-50'] = 'payments/recent50';
$route['payments/recent-200'] = 'payments/recent200';
$route['payments/recent-500'] = 'payments/recent500';
$route['payments/recent-800'] = 'payments/recent800';
$route['payments/recent-c1'] = 'payments/recentC1';
$route['payments/recent-c2'] = 'payments/recentC2';
$route['payments/recent-con'] = 'payments/recentCon';

#Export Members (formerly Mass Email)
$route['export-members'] = "mass_email/index/$0";
$route['mass-email'] = "mass_email/index/$0";

#Schedules
$route['schedules'] = "schedules/index";
$route['schedule/add'] = "schedules/add/$0";
$route['schedule/edit/(:num)'] = "schedules/edit/$1";
$route['schedule/delete/(:num)'] = "schedules/delete/$1";

#Settings
$route['settings'] = "settings/index/$0";
#$route['settings/membership/(:any)/(:num)'] = "settings/membership/$1/$2";
$route['settings/membership/delete/(:num)'] = "settings/delete/$1";

#Administrator Users
$route['users'] = "users/index/$0";
$route['user/add'] = "users/add/$0";
$route['user/edit/(:num)'] = "users/edit/$1";
$route['user/delete/(:num)'] = "users/delete/$1";
$route['forgot-password'] = "login/forgot_password/$0";
$route['reset-password/(:num)/(:num)'] = "login/reset_password/$1/$2";
