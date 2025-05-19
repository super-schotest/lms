<?php
defined('BASEPATH') or exit('No direct script access allowed');
//require_once BASEPATH."/database/DB.php";

/*website route*/
$route['default_controller'] = 'institute/home/institute_page_by_id';
$route['contact-us'] = 'institute/home/institute_contact_us';
$route['contact-inquiry'] = 'institute/home/inquiry';
$route['social-blog/(:num)'] = 'institute/home/institute_page_blog/$1';
$route['notification-details/(:num)'] = 'institute/home/instituteNotificationDetails/$1';
$route['event-info/(:num)'] = 'institute/home/instituteEventDetails/$1';
$route['about-us'] = 'institute/home/about';
$route['gallery'] = "institute/home/instituteGallery";
$route['gallery-detail/(:num)/(:num)'] = "institute/home/instituteGalleryDetail/$1/$2";
$route['blogs/(:num)'] = 'institute/home/blogs/$1';
$route['events'] = 'institute/home/events';
$route['notifications'] = 'institute/home/notifications';
$route['event/join'] = 'institute/home/joinEvent';
$route['student-registration'] = 'institute/home/studentForm';
$route['teacher-registration'] = 'institute/home/teacherForm';
$route['announcements'] = 'institute/student/announcements';
$route['announcement/(:num)'] = 'institute/student/announcement/$1';
$route['events/join-event'] = 'school/Events/joinEvents';
$route['contact-page'] = 'school/SocialInfo/contact_page';
$route['get-district'] = 'common/common/getDistrict';
$route['courses'] = 'institute/home/courses';
$route['courses-details/(:num)'] = 'institute/home/instituteCourseDetails/$1';

// school_web end here.

//Student Dashboard
$route['student-dashboard'] = 'student/home/profile';
$route['student-change-pass'] = 'student/home/changePass';
$route['student-liked-blogs/all/(:num)'] = 'student/likedBlogs/index/$1';
$route['student-liked-blogs/(:num)'] = 'student/likedBlogs/index/$1';
$route['student-liked-blogs/delete/(:num)'] = 'student/likedBlogs/delete/$1';
$route['student-update-profile-pic'] = "student/home/profile_pic";
$route['student/getConversation'] = 'student/conversation/getConversation';
$route['student/sendMessage'] = 'student/conversation/sendMessage';
$route['student/getUnreadConversation'] = 'student/conversation/getUnreadConversation';
$route['student/getNewMessages'] = 'student/conversation/getNewMessages';
$route['student/myteachers'] = 'student/home/teachers';
$route['student/principle'] = 'student/home/principle';

//Teacher Dashboard
$route['teacher-dashboard'] = 'teacher/home/profile';
$route['teacher-change-pass'] = 'teacher/home/changePass';
$route['teacher-liked-blogs/all/(:num)'] = 'teacher/likedBlogs/index/$1';
$route['teacher-liked-blogs/(:num)'] = 'teacher/likedBlogs/index/$1';
$route['teacher-liked-blogs/delete/(:num)'] = 'teacher/likedBlogs/delete/$1';
$route['teacher-announcement/all/(:num)'] = 'teacher/announcement/index/$1';
$route['teacher-announcement/add'] = 'teacher/announcement/add';
$route['teacher-announcement/edit/(:num)'] = 'teacher/announcement/edit/$1';
$route['teacher-announcement/(:num)'] = 'teacher/announcement/index/$1';
$route['teacher-announcement/delete/(:num)'] = 'teacher/announcement/delete/$1';
$route['teacher-announcement/fetchDescription/(:num)'] = 'teacher/announcement/fetchDescription/$1';
$route['teacher-announcement/getAnnouncementStats/(:num)'] = 'teacher/announcement/getAnnouncementStats/$1';
$route['teacher-update-profile-pic'] = "teacher/home/profile_pic";
$route['teacher/getConversation'] = 'teacher/conversation/getConversation';
$route['teacher/sendMessage'] = 'teacher/conversation/sendMessage';
$route['teacher/getUnreadConversation'] = 'teacher/conversation/getUnreadConversation';
$route['teacher/getNewMessages'] = 'teacher/conversation/getNewMessages';
$route['teacher/students/class/(:num)'] = 'teacher/home/students/$1';
$route['teacher/principle'] = 'teacher/home/principle';

/*common route*/
$route['login'] = 'common/common/login';
$route['forgotPassword'] = 'common/common/forgotPassword';
$route['logout'] = 'common/common/logout';
$route['reset_password/(:any)'] = 'website/home/resetPass/$1';

//commets api
$route['api/comments/post'] = 'common/CommentsApi/postComment';
$route['api/comments/like'] = 'common/CommentsApi/likeComment';
$route['api/comments/unlike'] = 'common/CommentsApi/unlikeComment';
$route['api/comments/report'] = 'common/CommentsApi/reportComment';
$route['api/sub_comments/post'] = 'common/CommentsApi/postSubComment';
//like dislike api
$route['api/blog/like'] = 'common/BlogApi/like';
$route['api/blog/dislike'] = 'common/BlogApi/dislike';
$route['api/blog/getLikes/(:num)'] = 'common/BlogApi/getBlogLikesCount/$1';
//rate school
$route['api/school/rate'] = 'common/SchoolApi/rateSchool';
//save user location to session
$route['api/location/post'] = 'common/common/saveUserLocation';
//save school map cords
$route['api/school/updateMapLocation'] = 'school/MyProfile/updateMapLocation';
$route['api/institute/updateMapLocation'] = 'institute/MyProfile/updateMapLocation';
