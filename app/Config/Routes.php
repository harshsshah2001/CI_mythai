<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Admin::index');

$routes->get('auth/login', 'Auth::login');
$routes->post('auth/check', 'Auth::checkLogin'); 
$routes->get('auth/logout', 'Auth::logout');

// Roles
$routes->get('roles', 'Roles::index');
$routes->post('roles/save', 'Roles::save');
$routes->post('roles/get_role_data', 'Roles::get_role_data');
$routes->post('roles/delete', 'Roles::delete');
$routes->post('roles/update_status', 'Roles::update_status');
$routes->post('roles/get_role', 'Roles::get_role');
$routes->post('roles/update', 'Roles::update');

//Permissions
$routes->get('permissions', 'Permissions::index');
$routes->post('permissions/save', 'Permissions::save');
$routes->post('permissions/get_permission', 'Permissions::get_permission');
$routes->post('permissions/update', 'Permissions::update');
$routes->post('permissions/delete', 'Permissions::delete');
$routes->post('permissions/get_permission_data', 'Permissions::get_permission_data');

// Role Permissions Management
$routes->get('role-permissions', 'RolePermissions::index');
$routes->post('role-permissions/get_roles', 'RolePermissions::get_roles');
$routes->post('role-permissions/get_permissions_by_role', 'RolePermissions::get_permissions_by_role');
$routes->post('role-permissions/save_permissions', 'RolePermissions::save_permissions');

// Users Management
$routes->get('users', 'Users::index');
$routes->post('users/get_users_data', 'Users::get_users_data');
$routes->post('users/save', 'Users::save');
$routes->post('users/get_user', 'Users::get_user');
$routes->post('users/update', 'Users::update');
$routes->post('users/delete', 'Users::delete');
$routes->post('users/update_status', 'Users::update_status');

// Agents
$routes->get('agents', 'Agents::index');
$routes->post('agents/get_agents_data', 'Agents::get_agents_data');
$routes->post('agents/save', 'Agents::save');
$routes->post('agents/check-unique', 'Agents::checkUnique');
$routes->post('agents/delete', 'Agents::delete');
$routes->post('agents/get_agent', 'Agents::get_agent');
$routes->post('agents/update', 'Agents::update');
$routes->post('agents/update_status', 'Agents::update_status');

// Tours
$routes->get('tours', 'Tours::index');
$routes->get('tours/create', 'Tours::create');
$routes->post('tours/get_tours_data', 'Tours::get_tours_data');
$routes->post('tours/delete', 'Tours::delete');
$routes->post('tours/delete_itinerary_image', 'Tours::delete_itinerary_image');
$routes->get('tours/edit/(:num)', 'Tours::edit/$1');
$routes->get('tours/edit-itinerary/(:num)', 'Tours::edit_itinerary/$1');
$routes->get('tours/edit-includes/(:num)', 'Tours::edit_includes/$1');
$routes->get('tours/edit-addons/(:num)', 'Tours::edit_addons/$1');
$routes->post('tours/delete_itinerary/(:num)', 'Tours::delete_itinerary/$1');
$routes->get('tours/edit-prices/(:num)', 'Tours::edit_prices/$1');

$routes->get('tours/destinations', 'Destinations::index');

$routes->post('tours/save_general', 'Tours::save_general');
$routes->post('tours/update_general', 'Tours::update_general');
$routes->post('tours/save_itinerary_single_day', 'Tours::save_itinerary_single_day');
$routes->post('tours/save_itinerary_multi_day', 'Tours::save_itinerary_multi_day');
$routes->post('tours/save_includes_excludes', 'Tours::save_includes_excludes');
$routes->post('tours/save_addons', 'Tours::save_addons');
$routes->post('tours/save_prices', 'Tours::save_prices');

// Destinations
$routes->get('destinations', 'Destinations::index');
$routes->post('destinations/get_destinations_data', 'Destinations::get_destinations_data');
$routes->post('destinations/save', 'Destinations::save');
$routes->post('destinations/get_destination', 'Destinations::get_destination');
$routes->post('destinations/update', 'Destinations::update');
$routes->post('destinations/delete', 'Destinations::delete');
$routes->post('destinations/update_status', 'Destinations::update_status');
$routes->get('destinations/options', 'Destinations::get_destination_options');

// Activities
$routes->get('activities', 'Activities::index');
$routes->post('activities/save', 'Activities::save');
$routes->post('activities/get_activities_data', 'Activities::get_activities_data');
$routes->post('activities/delete', 'Activities::delete');
$routes->post('activities/update_status', 'Activities::update_status');
$routes->post('activities/get_activity', 'Activities::get_activity');
$routes->post('activities/update', 'Activities::update');
$routes->get('activities/options', 'Activities::get_activity_options');

// Bookings
$routes->get('bookings', 'Bookings::index');
$routes->get('bookings/add-booking', 'Bookings::add_booking');
$routes->post('bookings/save', 'Bookings::save');
$routes->post('bookings/get_bookings_data', 'Bookings::get_bookings_data');
$routes->get('bookings/edit/(:num)', 'Bookings::edit/$1');
$routes->post('bookings/update', 'Bookings::update');
$routes->post('bookings/delete', 'Bookings::delete');
$routes->post('bookings/update_payment_status', 'Bookings::update_payment_status');
$routes->get('bookings/download_voucher/(:num)', 'Bookings::download_voucher/$1');
$routes->get('bookings/download_invoice/(:num)', 'Bookings::download_invoice/$1');

// Attractions
$routes->get('attractions', 'Attractions::index');
$routes->post('attractions/save', 'Attractions::save');
$routes->post('attractions/get_attractions_data', 'Attractions::get_attractions_data');
$routes->post('attractions/delete', 'Attractions::delete');
$routes->post('attractions/get_attraction', 'Attractions::get_attraction');
$routes->post('attractions/update', 'Attractions::update');
$routes->get('attractions/options', 'Attractions::get_attraction_options');

