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
|	https://codeigniter.com/userguide3/general/routing.html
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

$route['default_controller'] = 'UserController';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['home']                      = 'UserController/index';
$route['about']                     = 'UserController/about';
$route['portfolio']                 = 'UserController/portfolio';
$route['portfolio_details/(:any)']  = 'UserController/portfolio_details/$1';
$route['services']                  = 'UserController/services';
$route['blog']                      = 'UserController/blog';
$route['single_blog']               = 'UserController/single_blog';
$route['contact']                   = 'UserController/contact';
$route['contact_process']           = 'UserController/contact_process';
$route['elements']                  = 'UserController/elements';

$route['admin_contact']                 = 'AdminController/admin_contact';
$route['admin_contact_single/(:any)']   = 'AdminController/contact_single/$1';


$route['admin_login']       = 'AdminController/index';
$route['admin_login_act']   = 'AdminController/login_act';
$route['admin_log_out']     = 'AdminController/log_out';
$route['admin_dashboard']   = 'AdminController/dashboard';


$route['admin_portfolio_list']               = 'AdminController/portfolio_item_list';
$route['admin_portfolio_add']                = 'AdminController/portfolio_item_add';
$route['admin_portfolio_add_act']            = 'AdminController/portfolio_item_add_act';
$route['admin_portfolio_view/(:any)']        = 'AdminController/portfolio_item_view/$1';
$route['admin_portfolio_edit/(:any)']        = 'AdminController/portfolio_item_edit/$1';
$route['admin_portfolio_edit_act/(:any)']    = 'AdminController/portfolio_item_edit_act/$1';
$route['admin_portfolio_delete/(:any)']      = 'AdminController/portfolio_item_delete/$1';
