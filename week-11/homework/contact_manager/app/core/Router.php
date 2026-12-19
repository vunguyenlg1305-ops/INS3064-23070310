<?php
// ============================================================================
// Contact Manager (OOP MVC) — Router Class
// INS3064 · Homework 11 · Nguyen Long Vu (23070310)
// ============================================================================

declare(strict_types=1);

namespace App\Core;

use App\Controllers\ContactController;

class Router
{
    public function dispatch(): void
    {
        $route = $this->resolveRoute();
        $controller = new ContactController();

        switch ($route) {
            case '/':
            case '/contacts':
                $controller->index();
                break;

            case '/create':
            case '/contacts/create':
                $controller->create();
                break;

            case '/store':
            case '/contacts/store':
                $controller->store();
                break;

            case '/edit':
            case '/contacts/edit':
                $controller->edit();
                break;

            case '/update':
            case '/contacts/update':
                $controller->update();
                break;

            case '/delete':
            case '/contacts/delete':
                $controller->delete();
                break;

            default:
                http_response_code(404);
                echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>404 Not Found</title></head>'
                    . '<body style="font-family:Arial,sans-serif;padding:40px;"><h1>404 — Page Not Found</h1>'
                    . '<p><a href="index.php?route=/">Return to Contact Manager</a></p></body></html>';
                break;
        }
    }

    private function resolveRoute(): string
    {
        if (isset($_GET['route']) && is_string($_GET['route'])) {
            $route = '/' . trim($_GET['route'], '/');
            return $route === '//' ? '/' : $route;
        }

        return '/';
    }
}
