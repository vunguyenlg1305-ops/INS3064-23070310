<?php
declare(strict_types=1);

namespace App\Core;

use App\Controllers\CategoryController;
use App\Controllers\ProductController;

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

            default:
                http_response_code(404);
                echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>404 Not Found</title></head>'
                    . '<body style="font-family:Arial,sans-serif;padding:40px;"><h1>404 — Page Not Found</h1>'
                    . '<p><a href="index.php?route=/">Back to Products</a></p></body></html>';
                break;
        }
    }
}
