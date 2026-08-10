<?php

// Front Controller for GameRent Application

require_once __DIR__ . '/../config/config.php';

// Simple PSR-4 Autoloader
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../src/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

use Core\Router;
use Core\Auth;
use Controllers\AuthController;
use Controllers\ProfileController;
use Controllers\GameAccountController;
use Controllers\CategoryController;
use Controllers\UserController;
use Controllers\RentalController;
use Controllers\AdminDashboardController;

$router = new Router();

// Public / Home Route
$router->get('/', function() {
    if (!Auth::check()) {
        header('Location: /login');
    } elseif (Auth::isAdmin()) {
        header('Location: /admin/dashboard');
    } else {
        header('Location: /dashboard');
    }
    exit();
});

// Authentication Routes
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);

// User Routes
$router->get('/dashboard', [RentalController::class, 'userDashboard']);
$router->get('/catalog', [GameAccountController::class, 'catalog']);
$router->get('/accounts/{id}', [GameAccountController::class, 'detail']);
$router->post('/rentals', [RentalController::class, 'store']);
$router->get('/my-rentals', [RentalController::class, 'myRentals']);
$router->get('/my-rentals/{id}', [RentalController::class, 'rentalDetail']);
$router->get('/profile', [ProfileController::class, 'show']);
$router->post('/profile', [ProfileController::class, 'update']);

// Admin Dashboard & Reports
$router->get('/admin/dashboard', [AdminDashboardController::class, 'dashboard']);
$router->get('/admin/print-history', [AdminDashboardController::class, 'printHistory']);

// Admin Game Account Routes
$router->get('/admin/accounts', [GameAccountController::class, 'adminIndex']);
$router->get('/admin/accounts/create', [GameAccountController::class, 'adminCreate']);
$router->post('/admin/accounts/store', [GameAccountController::class, 'adminStore']);
$router->get('/admin/accounts/{id}/edit', [GameAccountController::class, 'adminEdit']);
$router->post('/admin/accounts/{id}/update', [GameAccountController::class, 'adminUpdate']);
$router->post('/admin/accounts/{id}/delete', [GameAccountController::class, 'adminDelete']);

// Admin Category Routes
$router->get('/admin/categories', [CategoryController::class, 'index']);
$router->post('/admin/categories/store', [CategoryController::class, 'store']);
$router->get('/admin/categories/{id}/edit', [CategoryController::class, 'edit']);
$router->post('/admin/categories/{id}/update', [CategoryController::class, 'update']);
$router->post('/admin/categories/{id}/delete', [CategoryController::class, 'delete']);

// Admin Member / User Routes
$router->get('/admin/members', [UserController::class, 'index']);
$router->get('/admin/members/create', [UserController::class, 'create']);
$router->post('/admin/members/store', [UserController::class, 'store']);
$router->get('/admin/members/{id}', [UserController::class, 'show']);
$router->get('/admin/members/{id}/edit', [UserController::class, 'edit']);
$router->post('/admin/members/{id}/update', [UserController::class, 'update']);
$router->post('/admin/members/{id}/delete', [UserController::class, 'delete']);

// Admin Rental Management & Process Return Routes
$router->get('/admin/rentals', [RentalController::class, 'adminRentals']);
$router->get('/admin/rentals/{id}/return', [RentalController::class, 'adminProcessReturnForm']);
$router->post('/admin/rentals/{id}/return', [RentalController::class, 'adminProcessReturn']);

// Dispatch incoming request
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
