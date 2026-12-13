<?php

require __DIR__ . '/db.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/models/Customer.php';
require __DIR__ . '/controllers/AuthController.php';
require __DIR__ . '/controllers/CustomerController.php';
require __DIR__ . '/controllers/DashboardController.php';
require __DIR__ . '/controllers/ProfileController.php';
require __DIR__ . '/models/Category.php';
require __DIR__ . '/models/Product.php';
require __DIR__ . '/controllers/ProductController.php';
require __DIR__ . '/models/Order.php';
require __DIR__ . '/controllers/OrderController.php';
require __DIR__ . '/models/AuditLog.php';
require __DIR__ . '/controllers/AdminLogController.php';
require __DIR__ . '/models/PasswordReset.php';
require __DIR__ . '/controllers/PasswordResetController.php';
require __DIR__ . '/models/EmailVerification.php';
require __DIR__ . '/controllers/EmailVerificationController.php';
require __DIR__ . '/models/UserPreference.php';
require __DIR__ . '/controllers/PreferenceController.php';
require __DIR__ . '/lang.php';

Flight::route('GET /login', [AuthController::class, 'loginForm']);
Flight::route('POST /login', [AuthController::class, 'login']);
Flight::route('GET /logout', [AuthController::class, 'logout']);
Flight::route('GET /register', [AuthController::class, 'registerForm']);
Flight::route('POST /register', [AuthController::class, 'register']);

Flight::route('GET /forgot-password', [PasswordResetController::class, 'requestForm']);
Flight::route('POST /forgot-password', [PasswordResetController::class, 'request']);
Flight::route('GET /reset-password/@token', [PasswordResetController::class, 'resetForm']);
Flight::route('POST /reset-password/@token', [PasswordResetController::class, 'reset']);

Flight::route('GET /', function () {
    requireLogin();
    (new CustomerController())->index();
});

Flight::route('GET /clients/new', function () {
    requireLogin();
    (new CustomerController())->createForm();
});

Flight::route('POST /clients/new', function () {
    requireLogin();
    (new CustomerController())->create();
});

Flight::route('GET /clients/@id/hard-delete', function ($id) {
    requireLogin();
    requireRole('administrateur');
    (new CustomerController())->hardDeleteForm($id);
});

Flight::route('POST /clients/@id/hard-delete', function ($id) {
    requireLogin();
    requireRole('administrateur');
    (new CustomerController())->hardDelete($id);
});

Flight::route('GET /clients/@id', function ($id) {
    requireLogin();
    (new CustomerController())->show($id);
});

Flight::route('GET /clients/@id/edit', function ($id) {
    requireLogin();
    requireAnyRole(['gestionnaire', 'administrateur']);
    (new CustomerController())->editForm($id);
});

Flight::route('POST /clients/@id/edit', function ($id) {
    requireLogin();
    requireAnyRole(['gestionnaire', 'administrateur']);
    (new CustomerController())->edit($id);
});

Flight::route('GET /clients/@id/delete', function ($id) {
    requireLogin();
    requireAnyRole(['gestionnaire', 'administrateur']);
    (new CustomerController())->deleteForm($id);
});

Flight::route('POST /clients/@id/delete', function ($id) {
    requireLogin();
    requireAnyRole(['gestionnaire', 'administrateur']);
    (new CustomerController())->delete($id);
});


Flight::route('GET /dashboard', function () {
    requireLogin();
    (new DashboardController())->index();
});

Flight::route('GET /products', function () {
    requireLogin();
    (new ProductController())->index();
});

Flight::route('GET /products/new', function () {
    requireLogin();
    requireAnyRole(['gestionnaire', 'administrateur']);
    (new ProductController())->createForm();
});

Flight::route('POST /products/new', function () {
    requireLogin();
    requireAnyRole(['gestionnaire', 'administrateur']);
    (new ProductController())->create();
});

Flight::route('GET /products/@id', function ($id) {
    requireLogin();
    (new ProductController())->show($id);
});

Flight::route('GET /products/@id/edit', function ($id) {
    requireLogin();
    requireAnyRole(['gestionnaire', 'administrateur']);
    (new ProductController())->editForm($id);
});

Flight::route('POST /products/@id/edit', function ($id) {
    requireLogin();
    requireAnyRole(['gestionnaire', 'administrateur']);
    (new ProductController())->edit($id);
});

Flight::route('GET /products/@id/delete', function ($id) {
    requireLogin();
    requireAnyRole(['gestionnaire', 'administrateur']);
    (new ProductController())->deleteForm($id);
});

Flight::route('POST /products/@id/delete', function ($id) {
    requireLogin();
    requireAnyRole(['gestionnaire', 'administrateur']);
    (new ProductController())->delete($id);
});

Flight::route('GET /products/@id/hard-delete', function ($id) {
    requireLogin();
    requireRole('administrateur');
    (new ProductController())->hardDeleteForm($id);
});

Flight::route('POST /products/@id/hard-delete', function ($id) {
    requireLogin();
    requireRole('administrateur');
    (new ProductController())->hardDelete($id);
});

Flight::route('GET /orders', function () {
    requireLogin();
    (new OrderController())->index();
});

Flight::route('GET /orders/new', function () {
    requireLogin();
    (new OrderController())->createForm();
});

Flight::route('POST /orders/new', function () {
    requireLogin();
    (new OrderController())->create();
});

Flight::route('GET /orders/@id/status', function ($id) {
    requireLogin();
    (new OrderController())->statusForm($id);
});

Flight::route('POST /orders/@id/status', function ($id) {
    requireLogin();
    (new OrderController())->updateStatus($id);
});


Flight::route('GET /orders/@id', function ($id) {
    requireLogin();
    (new OrderController())->show($id);
});

Flight::route('GET /admin/journal', function () {
    requireLogin();
    requireRole('administrateur');
    (new AdminLogController())->index();
});

Flight::map('error', function ($exception) {
    http_response_code(500);
    Flight::render('error', [
        'code' => 500,
        'title' => 'Erreur interne',
        'message' => 'Une erreur inattendue est survenue. Veuillez reessayer plus tard.',
        'backUrl' => '/'
    ]);
    exit;
});

Flight::map('notFound', function () {
    Flight::render('404');
});

Flight::route('GET /profile', function () {
    requireLogin();
    (new ProfileController())->show();
});

Flight::route('POST /profile/password', function () {
    requireLogin();
    (new ProfileController())->updatePassword();
});
    
Flight::route('GET /clients/@id/hard-delete', function ($id) {
    requireLogin();
    requireRole('administrateur');
    (new CustomerController())->hardDeleteForm($id);
});

Flight::route('POST /clients/@id/hard-delete', function ($id) {
    requireLogin();
    requireRole('administrateur');
    (new CustomerController())->hardDelete($id);
});

Flight::route('POST /profile/info', function () {
    requireLogin();
    (new ProfileController())->updateInfo();
});

Flight::route('GET /verify-email/@token', [EmailVerificationController::class, 'verify']);
Flight::route('GET /resend-verification', [EmailVerificationController::class, 'resendForm']);
Flight::route('POST /resend-verification', [EmailVerificationController::class, 'resend']);

require __DIR__ . '/models/Trash.php';
require __DIR__ . '/controllers/TrashController.php';

Flight::route('GET /admin/trash', function () {
    requireLogin();
    requireRole('administrateur');
    (new TrashController())->index();
});

Flight::route('GET /admin/trash/customers/@id/restore', function ($id) {
    requireLogin();
    requireRole('administrateur');
    (new TrashController())->restoreCustomer($id);
});

Flight::route('GET /admin/trash/products/@id/restore', function ($id) {
    requireLogin();
    requireRole('administrateur');
    (new TrashController())->restoreProduct($id);
});

Flight::route('GET /admin/trash/orders/@id/restore', function ($id) {
    requireLogin();
    requireRole('administrateur');
    (new TrashController())->restoreOrder($id);
});

Flight::route('GET /profile/preferences', function () {
    requireLogin();
    (new PreferenceController())->show();
});

Flight::route('POST /profile/preferences', function () {
    requireLogin();
    (new PreferenceController())->update();
});

Flight::route('GET /test-500', function () {
    undefined_function_test_500(); // Provoque l'erreur
});