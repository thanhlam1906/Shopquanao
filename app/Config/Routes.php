<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'RegisterController::index');
$routes->post('/', 'RegisterController::update');


$routes->get('/dang_nhap', 'LoginController::index');
$routes->post('/dang_nhap', 'LoginController::checkLogin');


$routes->get('/trang_chu', 'HomeController::index');
$routes->get('/dashboard', 'admin\DashboardController::index');


$routes->get('/tat_ca_san_pham', 'ProductController::index');
$routes->get('/tat_ca_san_pham', 'ProductController::show');


$routes->get('/dashboard/them_san_pham', 'admin\UpdateProductController::index');
$routes->post('/dashboard/them_san_pham', 'admin\UpdateProductController::update');


$routes->get('/chi_tiet_san_pham/', 'DetailProductController::index');
$routes->get('/chi_tiet_san_pham/show', 'DetailProductController::show');
$routes->get('/chi_tiet_san_pham/update', 'DetailProductController::update');
$routes->get('/chi_tiet_san_pham/buy', 'DetailProductController::buy');


$routes->get('/gio_hang', 'CartController::index');
$routes->get('/gio_hang/delete', 'CartController::delete');
$routes->post('/gio_hang/update', 'CartController::update');
$routes->get('/gio_hang/save_voucher', 'CartController::save');
$routes->get('/gio_hang/delete_select', 'CartController::deleteProduct_select');
$routes->get('/gio_hang/buy_select', 'CartController::buyProduct_select');


$routes->get('/user', 'UserController::index');
$routes->get('/user/huy_don', 'UserController::delete');
$routes->get('/user/thanh_toan', 'UserController::pay');
$routes->get('/user/xac_nhan_don_hang', 'UserController::confirm');
$routes->post('/user/update_tai_khoan', 'UserController::update');


$routes->get('/dashboard/voucher', 'admin\VoucherController::index');
$routes->post('/dashboard/voucher', 'admin\VoucherController::create');
$routes->post('/dashboard/voucher/update', 'admin\VoucherController::update');
$routes->get('/dashboard/voucher/delete', 'admin\VoucherController::delete');


$routes->get('/dashboard/danh_sach_san_pham', 'admin\ListController::index');
$routes->get('/dashboard/delete', 'admin\ListController::delete');


$routes->get('/dashboard/edit', 'admin\EditProductController::show');
$routes->post('/dashboard/edit', 'admin\EditProductController::update');


$routes->get('/dashboard/thong_ke', 'admin\StatisticController::index');
$routes->get('/dashboard/thong_ke/duyet', 'admin\StatisticController::duyet');
$routes->get('/dashboard/thong_ke/khong_duyet', 'admin\StatisticController::khong_duyet');
$routes->get('/dashboard/thong_ke/delete', 'admin\StatisticController::delete');


$routes->get('/dashboard/chi_tiet_don_hang', 'admin\DetailOrderController::index');

