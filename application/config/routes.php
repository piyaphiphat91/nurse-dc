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
$route['default_controller'] = 'dashboard';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Admin routes
$route['admin/departments/export'] = 'departments/export';
$route['admin/departments/create'] = 'departments/create';
$route['admin/departments/store'] = 'departments/store';
$route['admin/departments/view/(:num)'] = 'departments/view/$1';

// Content Management routes (Admin only)
$route['admin/content'] = 'content/index';
$route['admin/content/create'] = 'content/create';
$route['admin/content/edit/(:num)'] = 'content/edit/$1';
$route['admin/content/view/(:num)'] = 'content/view/$1';
$route['admin/content/delete/(:num)'] = 'content/delete/$1';
$route['admin/content/preview/(:num)'] = 'content/preview/$1';
$route['admin/content/media'] = 'content/media';
$route['admin/content/categories'] = 'content/categories';
$route['admin/content/edit-category/(:num)'] = 'content/edit_category/$1';
$route['admin/content/delete-category/(:num)'] = 'content/delete_category/$1';

// AJAX routes for content management
$route['admin/content/change-status'] = 'content/change_status';
$route['admin/content/update-order'] = 'content/update_order';
$route['admin/content/upload-file'] = 'content/upload_file';
$route['admin/content/delete-file'] = 'content/delete_file';
$route['admin/content/auto-save'] = 'content/auto_save';

// Public content routes
$route['page/(:any)'] = 'pages/view/$1';
$route['category/(:any)'] = 'pages/category/$1';
$route['admin/departments/edit/(:num)'] = 'departments/edit/$1';
$route['admin/departments/update/(:num)'] = 'departments/update/$1';
$route['admin/departments/delete/(:num)'] = 'departments/delete/$1';
$route['admin/departments'] = 'departments/index';

$route['admin/users/export_csv'] = 'admin/export_csv';
$route['admin/users/export_excel'] = 'admin/export_excel';
$route['admin/users/(:any)'] = 'admin/$1';
$route['admin/users'] = 'admin/users';
$route['admin/(:any)'] = 'admin/$1';
$route['admin'] = 'admin/users';

// Assessment routes
$route['assessment'] = 'assessment/index';
$route['assessment/burnout'] = 'assessment/burnout';
$route['assessment/burnout/save'] = 'assessment/save_burnout';
$route['assessment/burnout/submit'] = 'assessment/save_burnout';
$route['assessment/burnout/history'] = 'assessment/burnout_history';
$route['assessment/depression'] = 'assessment/depression';
$route['assessment/depression/save'] = 'assessment/depression_save';
$route['assessment/depression/submit'] = 'assessment/depression_save';
$route['assessment/depression/history'] = 'assessment/depression_history';
$route['assessment/stress'] = 'assessment/stress';
$route['assessment/stress/save'] = 'assessment/save_stress';
$route['assessment/stress/submit'] = 'assessment/save_stress';
$route['assessment/stress/history'] = 'assessment/stress_history';
$route['assessment/stress/techniques'] = 'assessment/stress_techniques';
$route['assessment/stress/techniques/(:any)'] = 'assessment/stress_techniques/$1';
$route['assessment/stress/technique/(:num)'] = 'assessment/stress_technique_detail/$1';
$route['assessment/view_assessment/(:num)'] = 'assessment/view_assessment/$1';
$route['assessment/view_stress_assessment/(:num)'] = 'assessment/view_stress_assessment/$1';
$route['assessment/api/stress_trend/(:num)'] = 'assessment/api_stress_trend_data/$1';
$route['assessment/statistics'] = 'assessment/statistics';
$route['assessment/stress_statistics'] = 'assessment/stress_statistics';

// Service Stats routes
$route['service_stats'] = 'service_stats/index';
$route['service_stats/daily'] = 'service_stats/daily';
$route['service_stats/history'] = 'service_stats/history';
$route['service_stats/view/(:num)'] = 'service_stats/view/$1';
$route['service_stats/edit/(:num)'] = 'service_stats/edit/$1';
$route['service_stats/delete/(:num)'] = 'service_stats/delete/$1';
$route['service_stats/export'] = 'service_stats/export';
$route['service_stats/check_duplicate'] = 'service_stats/check_duplicate';

// Settings routes
$route['settings/update_footer'] = 'settings/update_footer';
$route['settings'] = 'settings/index';
