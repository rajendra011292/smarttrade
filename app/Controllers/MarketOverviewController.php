<?php

namespace App\Controllers;

class MarketOverviewController
{
    public function index()
    {
        // Include the view with all necessary variables
        ob_start();
        include __DIR__ . '/../../views/market/overview.php';
        $content = ob_get_clean();
        include __DIR__ . '/../../views/layouts/main.php';
    }
}
