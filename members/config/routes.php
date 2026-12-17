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

$route['login'] = "login/index/$0";
$route['logout'] = "login/logout/$0";
$route['forgot-password'] = "login/forgot_password/$0";
$route['reset-password/(.+)'] = "login/resetpassword/$0";

$route['sign-up'] = 'registration/index/$0';

$route['dashboard'] = "dashboard/index/$0";
$route['feedback'] = "dashboard/feedback";

#Abstracts
$route['abstracts'] = "abstracts/index/$0";
$route['abstract/upload'] = "abstracts/upload_file/$0";
$route['abstract/delete/(:num)'] = 'abstracts/delete/$1';
$route['abstract/resend-receipt-confirmation/(:num)/(:num)'] = 'abstracts/abstract_notification/$1/$2';

#Members
$route['profile'] = "members/index/$0";
$route['profile/edit'] = "members/edit/$0";
$route['profile/update'] = "members/membership_status/$0";
$route['profile/resend-registration-confirmation'] = "members/email_confirmation/$0";
$route['profile/membership-account-update'] = "members/membership_account_update/$0";

#Payments
$route['payments'] = "payments/index/$0";
$route['payments/make'] = "payments/make_payment/$0";
$route['payments/history'] = "payments/view_payment_history/$0";
$route['payments/dragonpay'] = "payments/view_dragonpay/$0";

#Events
$route['events'] = "events/index/$0";
$route['events/make'] = "events/make_event/$0";
$route['events/history'] = "events/view_event_history/$0";
$route['events/dragonpay'] = "events/view_dragonpay/$0";

#invitations
$route['invitations'] = "invitations/index/$0";
$route['invitation/view/(:num)'] = "invitations/view/$1";

$route['test-email'] = "registration/test_email/$0";