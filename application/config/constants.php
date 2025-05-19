<?php
defined('BASEPATH') or exit('No direct script access allowed');
/*
|--------------------------------------------------------------------------
| Display Debug backtrace
|--------------------------------------------------------------------------
|
| If set to TRUE, a backtrace will be displayed along with php errors. If
| error_reporting is disabled, the backtrace will not display, regardless
| of this setting
|
*/
defined('SHOW_DEBUG_BACKTRACE') or define('SHOW_DEBUG_BACKTRACE', TRUE);
/*
|--------------------------------------------------------------------------
| File and Directory Modes
|--------------------------------------------------------------------------
|
| These prefs are used when checking and setting modes when working
| with the file system.  The defaults are fine on servers with proper
| security, but you may wish (or even need) to change the values in
| certain environments (Apache running a separate process for each
| user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
| always be used to set the mode correctly.
|
*/
defined('FILE_READ_MODE') or define('FILE_READ_MODE', 0644);
defined('FILE_WRITE_MODE') or define('FILE_WRITE_MODE', 0666);
defined('DIR_READ_MODE') or define('DIR_READ_MODE', 0755);
defined('DIR_WRITE_MODE') or define('DIR_WRITE_MODE', 0755);
/*
|--------------------------------------------------------------------------
| File Stream Modes
|--------------------------------------------------------------------------
|
| These modes are used when working with fopen()/popen()
|
*/
defined('FOPEN_READ') or define('FOPEN_READ', 'rb');
defined('FOPEN_READ_WRITE') or define('FOPEN_READ_WRITE', 'r+b');
defined('FOPEN_WRITE_CREATE_DESTRUCTIVE') or define('FOPEN_WRITE_CREATE_DESTRUCTIVE', 'wb'); // truncates existing file data, use with care
defined('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE') or define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE', 'w+b'); // truncates existing file data, use with care
defined('FOPEN_WRITE_CREATE') or define('FOPEN_WRITE_CREATE', 'ab');
defined('FOPEN_READ_WRITE_CREATE') or define('FOPEN_READ_WRITE_CREATE', 'a+b');
defined('FOPEN_WRITE_CREATE_STRICT') or define('FOPEN_WRITE_CREATE_STRICT', 'xb');
defined('FOPEN_READ_WRITE_CREATE_STRICT') or define('FOPEN_READ_WRITE_CREATE_STRICT', 'x+b');

defined('SUCCESS') or define('SUCCESS', 1); // no errors
defined('ERROR') or define('ERROR', 0); // generic error
defined('EXIT_CONFIG') or define('EXIT_CONFIG', 3); // configuration error
defined('EXIT_UNKNOWN_FILE') or define('EXIT_UNKNOWN_FILE', 4); // file not found
defined('EXIT_UNKNOWN_CLASS') or define('EXIT_UNKNOWN_CLASS', 5); // unknown class
defined('EXIT_UNKNOWN_METHOD') or define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT') or define('EXIT_USER_INPUT', 7); // invalid user input
defined('EXIT_DATABASE') or define('EXIT_DATABASE', 8); // database error
defined('EXIT__AUTO_MIN') or define('EXIT__AUTO_MIN', 9); // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX') or define('EXIT__AUTO_MAX', 125); // highest automatically-assigned error code
/*
 * Constant for layout for website, admin and other panels.
 * */
defined('HOME_LAYOUT_FOLDER') or define('HOME_LAYOUT_FOLDER', "site_layout/");
defined('PAGE_LAYOUT_FOLDER') or define('PAGE_LAYOUT_FOLDER', "page_layout/");
defined('PANEL_LAYOUT_FOLDER') or define('PANEL_LAYOUT_FOLDER', "../../common/views/panel_layout/");
defined('EMAIL_TEMPLATE') or define('EMAIL_TEMPLATE', "../../website/views/email_template/info_email");
defined('BASE_URL') or define('BASE_URL', (ENVIRONMENT === 'development') ? 'https://localhost/schotest.com/' : 'https://schotest.com/');
defined('WEBSITE_IMAGE_PATH') or define('WEBSITE_IMAGE_PATH', 'assets/images/website/');
defined('REGISTER_PATH') or define('REGISTER_PATH', 'assets/images/website/register/');
defined('SCHOOL_PATH') or define('SCHOOL_PATH', 'assets/uploads/schools/');
defined('INSTITUTE_PATH') or define('INSTITUTE_PATH', 'assets/uploads/institutes/');
defined('SCHOOL_LOGO_PATH') or define('SCHOOL_LOGO_PATH', 'https://schotest.com/assets/uploads/school_logo/');
defined('INSTITUTE_LOGO_PATH') or define('INSTITUTE_LOGO_PATH', 'https://schotest.com/assets/uploads/institute_logo/');
defined('PROSPECTUS_PATH') or define('PROSPECTUS_PATH', 'https://schotest.com/assets/uploads/prospectuses/');
defined('INSTITUTE_PATH') or define('INSTITUTE_PATH', 'assets/uploads/institutes/');
defined('BDE_PATH') or define('BDE_PATH', 'assets/uploads/bde/');
defined('STUDENT_PATH') or define('STUDENT_PATH', 'assets/uploads/student/');
defined('STC_PATH') or define('STC_PATH', 'assets/uploads/stateCoordinator/');
defined('TEAM_PATH') or define('TEAM_PATH', 'assets/uploads/team/');
defined('PROMOTER_PATH') or define('PROMOTER_PATH', 'assets/uploads/promoters/');
defined('FEATURE_PATH') or define('FEATURE_PATH', 'assets/uploads/features/');
defined('SCHOOL_FEATURE_PATH') or define('SCHOOL_FEATURE_PATH', 'assets/uploads/schoolFeatures/');
defined('INSTITUTE_FEATURE_PATH') or define('INSTITUTE_FEATURE_PATH', 'assets/uploads/instituteFeatures/');
defined('EVENT_PATH') or define('EVENT_PATH', 'assets/uploads/event/');
defined('BLOG_PATH') or define('BLOG_PATH', 'assets/uploads/blog/');
defined('S_ANNOUNCEMENT_PATH') or define('S_ANNOUNCEMENT_PATH', 'assets/uploads/announcements/');
defined('FACULTY_PATH') or define('FACULTY_PATH', 'assets/uploads/faculties/');
defined('ALUMNI_PATH') or define('ALUMNI_PATH', 'assets/uploads/alumni/');
defined('RESUME') or define('RESUME', 'assets/uploads/bde/resume/');
defined('ADMIN_DOC') or define('ADMIN_DOC', 'assets/uploads/adminDocuments/');
defined('ASSOCIATES_PATH') or define('ASSOCIATES_PATH', 'assets/uploads/associates/');
defined('SLIDER_PATH') or define('SLIDER_PATH', 'assets/uploads/slider/');
defined('NOTIFICATION_PATH') or define('NOTIFICATION_PATH', 'assets/uploads/notifications/');
defined('ABOUT_PATH') or define('ABOUT_PATH', 'assets/uploads/about/');
defined('NO_IMAGE_PATH') or define('NO_IMAGE_PATH', 'assets/images/no-image.jpg');
defined('VALUE_IMAGE') or define('VALUE_IMAGE', 'assets/images/website/values.png');
defined('NO_SCHOOL_PATH') or define('NO_SCHOOL_PATH', 'assets/images/no-school.png');
defined('LOGO_IMG') or define('LOGO_IMG', 'assets/uploads/logo.png');
defined('SOCIAL') or define('SOCIAL', 'assets/images/website/socials/');
defined('AADHAR') or define('AADHAR', 'assets/uploads/bde/doc/aadhar/');
defined('PAN') or define('PAN', 'assets/uploads/bde/doc/pan/');
defined('TEN') or define('TEN', 'assets/uploads/bde/doc/ten/');
defined('TENP') or define('TENP', 'assets/uploads/bde/doc/tenp/');
defined('TWE') or define('TWE', 'assets/uploads/bde/doc/twe/');
defined('TWEP') or define('TWEP', 'assets/uploads/bde/doc/twep/');
defined('GRAD') or define('GRAD', 'assets/uploads/bde/doc/gra/');
defined('RESI') or define('RESI', 'assets/uploads/bde/doc/resip/');
defined('INSERT') or define('INSERT', 'alert-success');
defined('UPDATE') or define('UPDATE', 'alert-info');
defined('DELETE') or define('DELETE', 'alert-danger');
defined('SCHOOL') or define('SCHOOL', '1');
defined('STUDENT') or define('STUDENT', '2');
defined('BDE') or define('BDE', '3');
defined('STC') or define('STC', '4');
defined('SU') or define('SU', '5');
defined('SE') or define('SE', '6');
defined('TEACHER') or define('TEACHER', '8');
defined('INSTITUTE') or define('INSTITUTE', '7');
defined('ADMIN') or define('ADMIN', 1);
defined('ADMIN_USER') or define('ADMIN_USER', 2);
defined('TEST') or define('TEST', false);
// define('RAZOR_KEY_ID', (TEST) ? 'rzp_test_8ZiWHDzqV1TB0w' : 'rzp_live_E1riiz74zPH9km');
// define('RAZOR_KEY_SECRET', (TEST) ? '6tTCukjZH26LXbI7711pJAxA' : 'uVIW66Zz2dtA8uzs6I27xPls');

define('RAZOR_KEY_ID', (TEST) ? 'rzp_test_vYlq0C20MdaMYU' : 'rzp_live_r7dclk00uWSt4t');
define('RAZOR_KEY_SECRET', (TEST) ? '5VFlfyycWpbhBHq49UE7hmpz' : 'UAntNhfdoBqyEUkuljD70LdU');

define('CURR', 'INR');
define('AMOUNT', 500);
define('SCHOOL_PLAN_PRIME', 825);
define('SCHOOL_PLAN_PREMIUM', 1179);
define('INSTITUTE_PLAN_PRIME', 825);
define('INSTITUTE_PLAN_PREMIUM', 1179);
define('ADDRESS', "Hari Vihar, Dwarka, Delhi(110059)");
define('NAME', "Skate-A-Thon");
define('DES', "Skate-A-Thon fee for registration");

defined('INSTITUTE_ID') or define('INSTITUTE_ID', 9173);
defined('SCHOTEST') or define('SCHOTEST', 'https://schotest.com/');
