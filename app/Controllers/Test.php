<?php
namespace App\Controllers;

class Test extends BaseController
{
    public function testRoutes()
    {
        echo "<h1>Testing Routes</h1>";
        
        // Test if controller methods exist
        $analytics = new \App\Controllers\Analytics();
        
        echo "<h2>Testing Analytics Controller Methods:</h2>";
        echo "<pre>";
        echo "documentProcessing exists: " . (method_exists($analytics, 'documentProcessing') ? 'YES' : 'NO') . "\n";
        echo "recommendations exists: " . (method_exists($analytics, 'recommendations') ? 'YES' : 'NO') . "\n";
        echo "</pre>";
        
        // Test view files
        echo "<h2>Testing View Files:</h2>";
        echo "<pre>";
        $view_path = APPPATH . 'Views/admin/ai/';
        echo "View directory exists: " . (is_dir($view_path) ? 'YES' : 'NO') . "\n";
        echo "document_processing.php exists: " . (file_exists($view_path . 'document_processing.php') ? 'YES' : 'NO') . "\n";
        echo "recommendations.php exists: " . (file_exists($view_path . 'recommendations.php') ? 'YES' : 'NO') . "\n";
        echo "</pre>";
        
        // Test routes
        echo "<h2>Current Routes:</h2>";
        echo "<pre>";
        $routes = \Config\Services::routes();
        print_r($routes->getRoutes('get'));
        echo "</pre>";
    }
}