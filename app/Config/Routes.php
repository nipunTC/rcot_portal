<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


$routes->get('/', 'Home::index');
$routes->get('/test', 'Home::index');



// user authentication routes
$routes->post('/login', 'UserController::login');

// admin routes
$routes->get('user/logout', 'UserController::logout');
$routes->get('/admin/dashboard', 'AdminController::index');
$routes->get('/admin/manage-users', 'AdminController::manage_users');
// edit user
$routes->get('/admin/edit-user/(:num)', 'AdminController::edit_user/$1');
// update user
$routes->post('admin/update-user/(:num)', 'AdminController::updateUser/$1');
// delete user
$routes->get('/admin/delete-user/(:num)', 'AdminController::delete_user/$1');
// add new user
$routes->get('/admin/add-user', 'AdminController::add_user');
// add user post
$routes->post('/admin/add-user', 'AdminController::addUserPost');
// app/Config/Routes.php
$routes->post('admin/manage-users/seach-user', 'AdminController::search');
// admin dashboard routes
$routes->get('/admin/dashboard', 'AdminController::index');
// manage subtags
$routes->get('/admin/manage-subtags', 'ManageLookupDataController::index');


// add Course 
$routes->post('/admin/add-course', 'ManageLookupDataController::addCourse');
// edit course
$routes->post('/admin/editCourse/(:num)', 'ManageLookupDataController::editCourse/$1');
// delete course
$routes->get('/admin/deleteCourse/(:num)', 'ManageLookupDataController::deleteCourse/$1');
// add subject
$routes->post('/admin/add-subject', 'ManageLookupDataController::addSubject');
// get course semesters for subject add form
$routes->get('/admin/get-course-semesters/(:num)', 'ManageLookupDataController::getCourseSemesters/$1');


// past paper routes
$routes->get('/admin/manage-pastpaper', 'PastPaperController::index');
//get subject list using course id
$routes->get('admin/get-course-subjects/(:num)', 'PastPaperController::getSubjects/$1');
// add pastpaper
$routes->post('/admin/pastpapers/add', 'PastPaperController::addPastpaper');
$routes->get('/admin/pastpapers/add', 'PastPaperController::addPastpaper');

// view pastpapers
$routes->get('/admin/pastpaper-list', 'PastPaperController::viewPassPaers');

 // View past papers (main page with pagination)
$routes->get('/admin/pastpaper-list', 'PastPaperController::viewPassPaers');

// Update past paper
$routes->post('/admin/pastpaper-update', 'PastPaperController::update');
$routes->post('admin/pastpapers/update', 'PastPaperController::update/$1');

// paper approval routes
$routes->get('admin/pastpapers/approve/(:num)', 'PastPaperController::approve/$1');
$routes->post('admin/pastpapers/approve/(:num)', 'PastPaperController::approve/$1');
// paper rejection routes
$routes->get('admin/pastpapers/reject/(:num)', 'PastPaperController::reject/$1');
$routes->post('admin/pastpapers/reject/(:num)', 'PastPaperController::reject/$1');

// Delete past paper
$routes->post('/admin/pastpaper-delete', 'PastPaperController::delete');
$routes->post('/admin/pastpaper-delete/(:num)', 'PastPaperController::delete/$1');
$routes->get('/admin/pastpaper-delete/(:num)', 'PastPaperController::delete/$1');

// Approve past paper
$routes->get('/admin/pastpaper-approve/(:num)', 'PastPaperController::approve/$1');
$routes->post('/admin/pastpaper-approve/(:num)', 'PastPaperController::approve/$1');

// Reject past paper
$routes->get('/admin/pastpaper-reject/(:num)', 'PastPaperController::reject/$1');
$routes->post('/admin/pastpaper-reject/(:num)', 'PastPaperController::reject/$1');

// Toggle status (activate/deactivate)
$routes->get('/admin/pastpaper-toggle/(:num)', 'PastPaperController::toggleStatus/$1');
$routes->post('/admin/pastpaper-toggle/(:num)', 'PastPaperController::toggleStatus/$1');

// Bulk actions
$routes->post('/admin/pastpaper-bulk-approve', 'PastPaperController::bulkApprove');
$routes->post('/admin/pastpaper-bulk-delete', 'PastPaperController::bulkDelete');

// Export
$routes->get('/admin/pastpaper-export-csv', 'PastPaperController::exportCSV');
$routes->get('/admin/pastpaper-export-pdf', 'PastPaperController::exportPDF');

// get subjects based on course and semester
$routes->get('/get-course-semesters/(:num)', 'ManageLookupDataController::getCourseSemesters/$1');
$routes->get('/get-course-exam-types/(:num)', 'ManageLookupDataController::getExamTypes/$1');
$routes->get('/get-subjects/(:num)/(:num)', 'ManageLookupDataController::getSubjects/$1/$2');
$routes->get('/get-years/(:num)/(:num)', 'ManageLookupDataController::getYears/$1/$2');
$routes->post('/search-papers', 'PastPaperController::searchPapers');

// Download hit counter
$routes->post('/increment-download-count/(:num)', 'PastPaperController::incrementDownloadCount/$1');

//pastpapers Deactivate and Activate routes
$routes->get('/admin/pastpapers/toggleStatus/(:num)', 'PastPaperController::toggleStatus/$1');

// 404 page route
$routes->get('/404', 'Home::notFound');

// Pending approval papers route
$routes->get('/admin/approvels', 'PastPaperController::pendingApprovalPapers');