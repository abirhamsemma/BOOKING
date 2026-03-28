<?php 
namespace App\Controllers;

class Debug extends BaseController
{
    public function routes()
    {
        echo "<h1>Current Routes</h1>";
        
        $routes = \Config\Services::routes();
        $allRoutes = [];
        
        // Get all defined routes
        foreach ($routes->getRoutes('get') as $route => $handler) {
            $allRoutes[] = "GET {$route} => {$handler}";
        }
        
        foreach ($routes->getRoutes('post') as $route => $handler) {
            $allRoutes[] = "POST {$route} => {$handler}";
        }
        
        sort($allRoutes);
        
        echo "<ul>";
        foreach ($allRoutes as $route) {
            echo "<li>{$route}</li>";
        }
        echo "</ul>";
    }
}