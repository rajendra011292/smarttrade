<?php


class Router {
    private $routes = [];
    
    public function __construct() {
        $this->registerRoutes();
    }
    
    private function registerRoutes() {
        // Authentication Routes
        $this->get('/auth/login', 'AuthController@showLogin');
        $this->post('/auth/login', 'AuthController@login');
        $this->get('/auth/register', 'AuthController@showRegister');
        $this->post('/auth/register', 'AuthController@register');
        $this->get('/auth/forgot-password', 'AuthController@showForgotPassword');
        $this->post('/auth/forgot-password', 'AuthController@sendReset');
        $this->get('/auth/reset-password', 'AuthController@showResetPassword');
        $this->post('/auth/reset-password', 'AuthController@resetPassword');
        $this->get('/auth/logout', 'AuthController@logout');
        
        // Dashboard
        $this->get('/', 'DashboardController@index');
        $this->get('/dashboard', 'DashboardController@index');
        
        // Setup Routes
        $this->get('/setup', 'SetupController@index');
        $this->get('/setup/create', 'SetupController@create');
        $this->post('/setup/store', 'SetupController@store');
        $this->get('/setup/:id', 'SetupController@show');
        $this->get('/setup/:id/edit', 'SetupController@edit');
        $this->post('/setup/:id/update', 'SetupController@update');
        $this->delete('/setup/:id', 'SetupController@destroy');
        
        // Watchlist Routes
        $this->get('/watchlist', 'WatchlistController@index');
        $this->post('/watchlist', 'WatchlistController@add');
        $this->delete('/watchlist/:id', 'WatchlistController@remove');
        
        // Hot Stocks Routes
        $this->get('/hot-stocks', 'HotStocksController@index');
        
        // Market Overview Routes
        $this->get('/market', 'MarketOverviewController@index');
        $this->get('/market/trends', 'MarketOverviewController@trends');
        $this->get('/market/sectors', 'MarketOverviewController@sectors');
        
        // Plan Routes
        $this->get('/plan', 'PlanController@index');
        $this->get('/plan/create', 'PlanController@create');
        $this->post('/plan', 'PlanController@store');
        $this->get('/plan/:id', 'PlanController@show');
        $this->get('/plan/:id/edit', 'PlanController@edit');
        $this->put('/plan/:id', 'PlanController@update');       
        $this->post('/plan/:id/cancel', 'PlanController@cancel');
        $this->delete('/plan/:id', 'PlanController@destroy');
        $this->get('/plan/:id/execute', 'PlanController@showExecute');
        $this->put('/plan/:id/execute', 'PositionController@storeposition');
        
        // Position Routes
        $this->get('/position', 'PositionController@index');
        $this->get('/position/:id', 'PositionController@show');
        $this->get('/position/:id/edit', 'PositionController@edit');
        $this->put('/position/:id', 'PositionController@update');
        $this->post('/position/:id/adjust', 'PositionController@adjust');
        $this->post('/position/:id/partial-close', 'PositionController@partialClose');
        $this->post('/position/:id/close', 'PositionController@close');
        
        // Journal Routes
        $this->get('/journal', 'JournalController@index');
        $this->get('/journal/:id', 'JournalController@show');
        $this->post('/journal/:id/update-tags', 'JournalController@updateTags');
        
        // Analysis Routes
        $this->get('/analysis', 'AnalysisController@dashboard');
        $this->get('/analysis/metrics', 'AnalysisController@metrics');
        $this->get('/analysis/patterns', 'AnalysisController@patterns');
        $this->get('/analysis/compare', 'AnalysisController@compare');
        
        // User Profile Routes
        $this->get('/profile', 'ProfileController@show');
        $this->post('/profile/update', 'ProfileController@update');
        $this->post('/profile/change-password', 'ProfileController@changePassword');
    }
    
    public function get($route, $action) {
        $this->routes['GET'][$route] = $action;
    }
    
    public function post($route, $action) {
        $this->routes['POST'][$route] = $action;
    }
    
    public function put($route, $action) {
        $this->routes['PUT'][$route] = $action;
    }
    
    public function delete($route, $action) {
        $this->routes['DELETE'][$route] = $action;
    }
    
    public function dispatch($uri, $method) {
        $route = $this->matchRoute($uri, $method);
        
        if ($route) {
            list($controller, $action) = explode('@', $route['action']);
            $this->callController($controller, $action, $route['params'] ?? []);
        } else {
            http_response_code(404);
            echo "404 - Page Not Found";
        }
    }
    
    private function matchRoute($uri, $method) {
        // First, try to match exact route
        if (isset($this->routes[$method][$uri])) {
            return [
                'action' => $this->routes[$method][$uri],
                'params' => []
            ];
        }
        
        // If no exact match, try to match dynamic routes
        foreach ($this->routes[$method] ?? [] as $route => $action) {
            // Skip exact matches we already checked
            if ($route === $uri) {
                continue;
            }
            
            // Convert route to regex pattern
            $pattern = preg_replace('/:(\w+)/', '(?P<$1>[^/]+)', $route);
            $pattern = '@^' . $pattern . '$@';
            
            if (preg_match($pattern, $uri, $matches)) {
                // Extract route parameters (not query string parameters)
                $params = [];
                $urlParams = [];
                
                foreach ($matches as $key => $value) {
                    if (!is_numeric($key) && $key !== 0) {
                        $urlParams[$key] = $value;
                        $params[] = $value;
                    }
                }
                
                // Store URL route parameters in $_GET only if they don't conflict with query string
                // This preserves query string parameters like ?status=planned&search=AAPL
                foreach ($urlParams as $key => $value) {
                    if (!isset($_GET[$key])) {
                        $_GET[$key] = $value;
                    }
                }
                
                return [
                    'action' => $action,
                    'params' => $params
                ];
            }
        }
        
        return null;
    }
    
    private function callController($controller, $action, $params = []) {
        $controllerClass = "App\\Controllers\\{$controller}";
        
        if (class_exists($controllerClass)) {
            $instance = new $controllerClass();
            
            // Check if the method exists and is callable
            if (!method_exists($instance, $action) || !is_callable([$instance, $action])) {
                http_response_code(500);
                echo "Action not found: {$controllerClass}@{$action}";
                return;
            }
            
            // Call the method with parameters
            call_user_func_array([$instance, $action], $params);
        } else {
            http_response_code(500);
            echo "Controller not found: {$controllerClass}";
        }
    }
}