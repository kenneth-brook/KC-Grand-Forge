<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/lib/helpers.php';

$site = require app_path('config/site.php');
$navigation = require app_path('data/navigation.php');
$services = require app_path('data/services.php');
$products = require app_path('data/products.php');

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$basePath = parse_url($site['base_url'] ?? '', PHP_URL_PATH) ?: '';
$basePath = rtrim($basePath, '/');

if ($basePath !== '' && kc_starts_with($uri, $basePath)) {
    $uri = substr($uri, strlen($basePath)) ?: '/';
}

$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($basePath === '' && $scriptDir && $scriptDir !== '/' && kc_starts_with($uri, $scriptDir)) {
    $uri = substr($uri, strlen($scriptDir)) ?: '/';
}

if ($uri === '/index.php' || $uri === '/public/index.php') {
    $uri = '/';
}

$path = '/' . trim($uri, '/');
$path = $path === '//' ? '/' : $path;

$routes = [
    '/' => ['file' => 'home.php', 'meta' => page_meta('Kennetic Concepts | We Forge Solutions', 'Practical software systems, managed web care, custom Shopify components, and civic platform products.')],
    '/services' => ['file' => 'services.php', 'meta' => page_meta('Services | Kennetic Concepts', 'Site correction, managed website care, custom web apps, Shopify components, and systems support.')],
    '/services/managed-care' => ['file' => 'service-managed-care.php', 'meta' => page_meta('Managed Website Care | Kennetic Concepts', 'Managed hosting, SSL, backups, DNS maintenance, and monthly site support.')],
    '/services/site-correction' => ['file' => 'service-site-correction.php', 'meta' => page_meta('Site Correction | Kennetic Concepts', 'Repair, stabilize, and modernize broken or outdated websites.')],
    '/services/shopify-components' => ['file' => 'service-shopify-components.php', 'meta' => page_meta('Shopify Components | Kennetic Concepts', 'Custom Shopify sections, storefront logic, and campaign components.')],
    '/services/custom-web-apps' => ['file' => 'service-custom-web-apps.php', 'meta' => page_meta('Custom Web Apps | Kennetic Concepts', 'Custom dashboards, admin panels, portals, and operational tools.')],
    '/products' => ['file' => 'products.php', 'meta' => page_meta('Products | Kennetic Concepts', 'Flagship Kennetic product concepts including Civic Anvil, ForgePress, and FlipForge.')],
    '/products/civic-anvil' => ['file' => 'product-civic-anvil.php', 'meta' => page_meta('Civic Anvil | Kennetic Concepts', 'Kennetic’s flagship modular civic and community platform.')],
    '/field-notes' => ['file' => 'field-notes.php', 'meta' => page_meta('Field Notes | Kennetic Concepts', 'Build notes, lessons, case studies, product updates, and practical web systems writing.')],
    '/about' => ['file' => 'about.php', 'meta' => page_meta('About | Kennetic Concepts', 'Kennetic Concepts builds practical software systems forged from real operational problems.')],
    '/process' => ['file' => 'process.php', 'meta' => page_meta('Process | Kennetic Concepts', 'How Kennetic diagnoses, plans, builds, launches, and supports digital systems.')],
    '/contact' => ['file' => 'contact.php', 'meta' => page_meta('Contact | Kennetic Concepts', 'Start a project, request site help, or ask about managed website care.')],
];

$route = $routes[$path] ?? ['file' => '404.php', 'meta' => page_meta('Page Not Found | Kennetic Concepts', 'The requested page could not be found.')];
http_response_code(isset($routes[$path]) ? 200 : 404);

$currentPath = $path;
$pageFile = app_path('pages/' . $route['file']);
$meta = $route['meta'];

require app_path('partials/head.php');
require app_path('partials/header.php');
require $pageFile;
require app_path('partials/footer.php');
