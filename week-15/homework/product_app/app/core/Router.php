<?php
declare(strict_types=1);

namespace App\Core;

use App\Controllers\ApiController;
use App\Controllers\AuthController;
use App\Controllers\CategoryController;
use App\Controllers\ProductController;
use App\Controllers\UserController;

class Router
{
    public function dispatch(): void
    {
        $route = '/';
        if (isset($_GET['route']) && is_string($_GET['route'])) {
            $route = '/' . trim($_GET['route'], '/');
            if ($route === '//') {
                $route = '/';
            }
        }

        // Public guest-only auth routes
        if ($route === '/login') {
            Auth::requireGuest();
            (new AuthController())->login();
            return;
        }
        if ($route === '/register') {
            Auth::requireGuest();
            (new AuthController())->register();
            return;
        }
        if ($route === '/logout') {
            (new AuthController())->logout();
            return;
        }

        // JSON API routes (authenticated; return 401 JSON if unauthenticated)
        if (str_starts_with($route, '/api/')) {
            if (!Auth::check()) {
                http_response_code(401);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'message' => 'Authentication required.']);
                exit;
            }
            $api = new ApiController();
            $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
            if ($method === 'POST' && strtoupper((string) ($_POST['_method'] ?? '')) === 'DELETE') {
                $method = 'DELETE';
            }

            if ($route === '/api/categories' && $method === 'GET') {
                $api->categories();
                return;
            }
            if ($route === '/api/products' && $method === 'GET') {
                $api->listProducts();
                return;
            }
            if ($route === '/api/products' && $method === 'POST') {
                $api->createProduct();
                return;
            }
            if (preg_match('#^/api/products/(\d+)$#', $route, $m) && $method === 'DELETE') {
                $api->deleteProduct((int) $m[1]);
                return;
            }

            http_response_code(404);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'API endpoint not found.']);
            return;
        }

        // Protected HTML routes
        Auth::requireLogin();

        switch ($route) {
            case '/':
            case '/products':
                (new ProductController())->index();
                break;
            case '/products/show':
                (new ProductController())->show();
                break;
            case '/products/create':
                (new ProductController())->create();
                break;
            case '/products/store':
                (new ProductController())->store();
                break;
            case '/products/edit':
                (new ProductController())->edit();
                break;
            case '/products/update':
                (new ProductController())->update();
                break;
            case '/products/delete':
                (new ProductController())->delete();
                break;

            case '/categories':
                (new CategoryController())->index();
                break;
            case '/categories/create':
                (new CategoryController())->create();
                break;
            case '/categories/store':
                (new CategoryController())->store();
                break;
            case '/categories/edit':
                (new CategoryController())->edit();
                break;
            case '/categories/update':
                (new CategoryController())->update();
                break;
            case '/categories/delete':
                (new CategoryController())->delete();
                break;

            case '/profile':
                (new UserController())->profile();
                break;
            case '/change-password':
                (new UserController())->changePassword();
                break;

            default:
                http_response_code(404);
                echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>404 Not Found</title></head>'
                    . '<body style="font-family:Arial,sans-serif;padding:40px;"><h1>404 — Page Not Found</h1>'
                    . '<p><a href="index.php?route=/">Back to Products</a></p></body></html>';
                break;
        }
    }
}
