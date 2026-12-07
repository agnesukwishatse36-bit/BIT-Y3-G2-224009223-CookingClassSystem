<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Support/helpers.php';
require_once __DIR__ . '/../src/Support/Csrf.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Models/Chef.php';
require_once __DIR__ . '/../src/Models/CookingClass.php';
require_once __DIR__ . '/../src/Models/Booking.php';
require_once __DIR__ . '/../src/Controllers/AuthController.php';
require_once __DIR__ . '/../src/Controllers/AdminController.php';
require_once __DIR__ . '/../src/Controllers/StudentController.php';
require_once __DIR__ . '/../src/Controllers/PageController.php';
require_once __DIR__ . '/../src/Controllers/ApiController.php';

$route = $_GET['r'] ?? 'home';
$method = $_SERVER['REQUEST_METHOD'];
$auth = new AuthController();
$admin = new AdminController();
$student = new StudentController();
$page = new PageController();
$api = new ApiController();

$routes = [
  'home' => fn() => $page->home(),
  'classes' => fn() => $page->classes(),
  'chefs' => fn() => $page->chefs(),
  'login' => fn() => $method === 'POST' ? $auth->login() : $auth->loginForm(),
  'register' => fn() => $method === 'POST' ? $auth->register() : $auth->registerForm(),
  'admin.setup' => fn() => $method === 'POST' ? $auth->setupAdmin() : $auth->setupAdminForm(),
  'logout' => fn() => $auth->logout(),
  'admin.dashboard' => fn() => $admin->dashboard(),
  'admin.chefs' => fn() => $admin->chefs(),
  'admin.chef.save' => fn() => $admin->saveChef(),
  'admin.chef.delete' => fn() => $admin->deleteChef(),
  'admin.classes' => fn() => $admin->classes(),
  'admin.class.save' => fn() => $admin->saveClass(),
  'admin.class.delete' => fn() => $admin->deleteClass(),
  'admin.bookings' => fn() => $admin->bookings(),
  'admin.booking.status' => fn() => $admin->updateBooking(),
  'student.dashboard' => fn() => $student->dashboard(),
  'student.book' => fn() => $student->book(),
  'student.bookings' => fn() => $student->bookings(),
  'student.booking.cancel' => fn() => $student->cancelBooking(),
  'api.classes' => fn() => $api->classes(),
];
if (!isset($routes[$route])) { http_response_code(404); $page->notFound(); exit; }
$routes[$route]();
