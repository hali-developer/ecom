<?php 
date_default_timezone_set("Asia/Karachi"); 

//== URL 
define('URL','http://localhost/hammad/ecom/');

//== FILES STORAGE  
define('AURL',URL."production/index.php/");
define('ADASSETS',URL."theme/admin/");
define('ASSETS',URL."theme/");
define('IMAGES','https://www.megashop.com.pk/theme/images/product/');
define('PATH',$_SERVER['DOCUMENT_ROOT']."/theme/");

//== DATABASE
define('SERVER','localhost');
define('DBNAME','u897113946_demo');
define('DBUSER','root');
define('DBPASS','');

//== SITE DATA
define('SITENAME','www.domain.com.pk/');
define('SITE','domain.com.pk');


define('CURRENCY','$'); 
define('EXT','.php'); 
define('ADDRESS','First Floor, Building no 01 Lahore.'); 
define('POADDRESS','First Floor, Building no 01 Lahore.'); 
define('PHONE','03001234567');
define('EMAIL','customercare@domain.com.pk');
define('ORDEREMAIL','sales@domain.com.pk');
define('CUSTOMERCARE','03001234567');
define('CC','customercare@domain.com.pk');
define('BCC','customercare@domain.com.pk');
define('PIN','12345 12345');

define('username', ""); 
define('password', "");

define('facebook','https://www.facebook.com/');
define('twitter','https://twitter.com');
define('google','https://plus.google.com/');
define('youtube','https://www.youtube.com/channel/');
define('linkedin','https://www.linkedin.com');
define('instagram','https://www.instagram.com/');
define('tiktok','');
define('whatsapp','');

define('DELIVERY',1500);
define('CHARGE',200);
define('DISCOUNT',0.05);

define('STAGE','LIVE'); //LIVE
define('MODE','LIVE'); //LIVE

//== STATIC PAGES SLUG
define('ABOUT_US_SLUG', 'about-us');
define('CONTACT_US_SLUG', 'contact-us');
define('PRIVACY_POLICY_SLUG', 'privacy-policy');
define('SHIPPING_POLICY_SLUG', 'shipping-policy');
define('REFUND_POLICY_SLUG', 'refund-policy');

define('CART_SLUG', 'cart');
define('CHECKOUT_SLUG', 'checkout');
define('ORDER_CONFIRM_SLUG', 'order-confirmed');
define('ORD_NUMBER_SEQ', 'ORD-');

define('SEARCH_SLUG', 'search');

define('LOGIN_SLUG', 'login');
define('SIGNUP_SLUG', 'signup');
define('LOGOUT_SLUG', 'logout');




?>