<?php
/**
 * Web Routes
 */

// Load helpers
require_once APP_PATH . '/Database.php';
require_once APP_PATH . '/helpers.php';

// Define routes
$routes = [
    'GET' => [
        '/' => 'HomeController@index',
        '/login' => 'AuthController@showLogin',
        '/dashboard' => 'DashboardController@index',
        '/patients' => 'PatientController@index',
        '/patients/create' => 'PatientController@create',
        '/patients/{id}' => 'PatientController@show',
        '/patients/{id}/edit' => 'PatientController@edit',
        '/test-templates' => 'TestTemplateController@index',
        '/test-templates/create' => 'TestTemplateController@create',
        '/test-templates/{id}/edit' => 'TestTemplateController@edit',
        '/reports' => 'ReportController@index',
        '/reports/create' => 'ReportController@create',
        '/reports/{id}' => 'ReportController@show',
        '/reports/{id}/edit' => 'ReportController@edit',
        '/reports/{id}/finalize' => 'ReportController@finalize',
        '/view-report/{token}' => 'PublicReportController@view', // Public report access
        '/view-report/{token}/print-bw' => 'PublicReportController@printBw', // B&W print
        '/verify/{token}' => 'VerificationController@verify',
        '/expenses' => 'ExpenseController@index',
        '/expenses/create' => 'ExpenseController@create',
        '/users' => 'UserController@index',
        '/users/create' => 'UserController@create',
        '/settings' => 'SettingsController@index',
        '/settings/print-template' => 'SettingsController@printTemplate',
        '/logout'           => 'AuthController@logout',
        '/forgot-password'  => 'ForgotPasswordController@showForm',
        '/reset-password/{token}' => 'ForgotPasswordController@showReset',
    ],
    'POST' => [
        '/login' => 'AuthController@login',
        '/logout' => 'AuthController@logout',
        '/patients/store' => 'PatientController@store',
        '/patients/{id}/update' => 'PatientController@update',
        '/patients/{id}/delete' => 'PatientController@destroy',
        '/patients/search' => 'PatientController@search',
        '/test-templates/store' => 'TestTemplateController@store',
        '/test-templates/{id}/update' => 'TestTemplateController@update',
        '/test-templates/{id}/toggle-status' => 'TestTemplateController@toggleStatus',
        '/test-templates/{id}/delete' => 'TestTemplateController@delete',
        '/reports/store' => 'ReportController@store',
        '/reports/{id}/update' => 'ReportController@update',
        '/reports/{id}/status' => 'ReportController@updateStatus',
        '/reports/{id}/delete' => 'ReportController@destroy',
        '/expenses/store' => 'ExpenseController@store',
        '/expenses/{id}/delete' => 'ExpenseController@destroy',
        '/users/store' => 'UserController@store',
        '/users/{id}/toggle-status' => 'UserController@toggleStatus',
        '/users/{id}/delete' => 'UserController@destroy',
        '/settings/clinic' => 'SettingsController@updateClinic',
        '/settings/report' => 'SettingsController@updateReport',
        '/settings/system' => 'SettingsController@updateSystem',
        '/settings/password' => 'SettingsController@changePassword',
        '/doctors/store' => 'DoctorController@store',
        '/doctors/{id}/update' => 'DoctorController@update',
        '/doctors/{id}/signature' => 'DoctorController@uploadSignature',
        '/doctors/{id}/set-active' => 'DoctorController@setActive',
        '/doctors/{id}/delete'    => 'DoctorController@destroy',
        '/forgot-password'        => 'ForgotPasswordController@sendLink',
        '/reset-password/{token}' => 'ForgotPasswordController@doReset',
    ],
];

function route($uri, $method)
{
    global $routes;

    // Remove base path if exists
    $uri = str_replace('/clinic-report', '', $uri);
    $uri = $uri ?: '/';

    // Check for exact match
    if (isset($routes[$method][$uri])) {
        return dispatch($routes[$method][$uri]);
    }

    // Check for dynamic routes
    foreach ($routes[$method] as $route => $handler) {
        $pattern = preg_replace('/\{[a-zA-Z]+\}/', '([^/]+)', $route);
        $pattern = '#^' . $pattern . '$#';

        if (preg_match($pattern, $uri, $matches)) {
            array_shift($matches);
            return dispatch($handler, $matches);
        }
    }

    // 404 Not Found
    http_response_code(404);
    echo "404 - Page Not Found";
}

function dispatch($handler, $params = [])
{
    list($controller, $method) = explode('@', $handler);

    $controllerFile = APP_PATH . '/Controllers/' . $controller . '.php';

    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        $controllerInstance = new $controller();
        return call_user_func_array([$controllerInstance, $method], $params);
    }

    die("500 - Internal Server Error");
}
