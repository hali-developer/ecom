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
$route['default_controller'] = 'Web';
$route['translate_uri_dashes'] = FALSE;

$route['404_override'] = 'Error404';

// MAIN PAGES ====================
$route['/'] = 'Web/index';
$route[SEARCH_SLUG] = 'Web/search';

// STATIC PAGES ROUTES ====================
$route[ABOUT_US_SLUG] = 'Web/about_us';
$route[CONTACT_US_SLUG] = 'Web/contact_us';
$route[PRIVACY_POLICY_SLUG] = 'Web/privacy_policy';
$route[SHIPPING_POLICY_SLUG] = 'Web/shipping_policy';
$route[REFUND_POLICY_SLUG] = 'Web/refund_policy';
$route['sitemap.xml'] = 'Web/sitemap';

// CART/CHECKOUT ROUTES ====================
$route[CART_SLUG] = 'Shop/cart';
$route[CHECKOUT_SLUG] = 'Shop/checkout';
$route[ORDER_CONFIRM_SLUG.'/(:any)'] = 'Shop/order_confirm/$1';

// USER ROUTES ====================
$route[LOGIN_SLUG] = 'User/login';
$route[SIGNUP_SLUG] = 'User/register';
$route[LOGOUT_SLUG] = 'User/logout';

// PRODUCTS & CATEGORIES ROUTES ====================
$route['(:any).html'] = 'Web/product/$1';
$route['(:any)'] = 'Web/category/$1';
$route['(:any)/page/(:num)'] = 'Web/category/$1/$2';
