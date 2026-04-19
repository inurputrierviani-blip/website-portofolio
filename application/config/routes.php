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
|	$route['404_override'] = '';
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

$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

/*
| -------------------------------------------------------------------------
| FRONTEND ROUTES
| -------------------------------------------------------------------------
*/
$route['skill/(:any)'] = 'welcome/skill/$1';
$route['send-message'] = 'welcome/send_message';

/*
| -------------------------------------------------------------------------
| ADMIN AUTHENTICATION ROUTES
| -------------------------------------------------------------------------
*/
$route['admin'] = 'admin/index';
$route['admin/login'] = 'admin/login';
$route['admin/logout'] = 'admin/logout';

/*
| -------------------------------------------------------------------------
| ADMIN PROFILE ROUTES
| -------------------------------------------------------------------------
*/
$route['admin/update_profile'] = 'admin/update_profile';

/*
| -------------------------------------------------------------------------
| ADMIN SKILLS CRUD ROUTES
| -------------------------------------------------------------------------
*/
// Create
$route['admin/add_skill'] = 'admin/add_skill';

// Read (AJAX)
$route['admin/get_skill/(:num)'] = 'admin/get_skill/$1';

// Update
$route['admin/update_skill'] = 'admin/update_skill';  // POST only, ID from form

// Delete
$route['admin/delete_skill/(:num)'] = 'admin/delete_skill/$1';

/*
| -------------------------------------------------------------------------
| ADMIN PROJECTS CRUD ROUTES
| -------------------------------------------------------------------------
*/
// Create
$route['admin/add_project'] = 'admin/add_project';

// Read (AJAX)
$route['admin/get_project/(:num)'] = 'admin/get_project/$1';

// Update
$route['admin/update_project'] = 'admin/update_project';  // POST only, ID from form

// Delete
$route['admin/delete_project/(:num)'] = 'admin/delete_project/$1';

/*
| -------------------------------------------------------------------------
| ADMIN EXPERIENCE CRUD ROUTES
| -------------------------------------------------------------------------
*/
// Create
$route['admin/add_experience'] = 'admin/add_experience';

// Read (AJAX)
$route['admin/get_experience/(:num)'] = 'admin/get_experience/$1';

// Update
$route['admin/update_experience'] = 'admin/update_experience';  // POST only, ID from form

// Delete
$route['admin/delete_experience/(:num)'] = 'admin/delete_experience/$1';

/*
| -------------------------------------------------------------------------
| ADMIN MESSAGES ROUTES
| -------------------------------------------------------------------------
*/
// View message detail (AJAX)
$route['admin/view_message/(:num)'] = 'admin/view_message/$1';

// Mark single message as read (AJAX) - optional, kept for compatibility
$route['admin/mark_message_read/(:num)'] = 'admin/mark_message_read/$1';

// Mark all messages as read (AJAX)
$route['admin/mark_all_read'] = 'admin/mark_all_read';

// Delete message
$route['admin/delete_message/(:num)'] = 'admin/delete_message/$1';

// Tambahkan route untuk download
$route['download/(:any)'] = 'welcome/download/$1';