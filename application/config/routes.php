<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Violation routes (case-insensitive and subpaths fallback)
$route['violation'] = 'Violation';
$route['violation/(:any)'] = 'Violation/$1';
$route['Violation'] = 'Violation';
$route['Violation/(:any)'] = 'Violation/$1';

// Screenshot routes (case-insensitive and subpaths fallback)
$route['screenshot'] = 'Screenshot';
$route['screenshot/(:any)'] = 'Screenshot/$1';
$route['Screenshot'] = 'Screenshot';
$route['Screenshot/(:any)'] = 'Screenshot/$1';
