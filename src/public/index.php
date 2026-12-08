<?php

require __DIR__ . '/../bootstrap.php';

use Firewwdev\Router\RouteCollection;
use Firewwdev\Router\RouteMatcher;
use Firewwdev\Router\Response;
use Firewwdev\Router\Router;

use Firewwdev\App\Controllers\ChatController;

use Firewwdev\App\Services\ChatService;
use Firewwdev\App\Services\AiService;
use Firewwdev\App\Services\IntentClassifier;


// -> Router
$rc = new RouteCollection();
$rm = new RouteMatcher();
$router = new Router($rc, $rm);

// -> Services
$intentClassifier = new IntentClassifier();
$aiService = new AiService();
$chatService = new ChatService($intentClassifier, $aiService);

// -> Controllers
$chatController = new ChatController($chatService);

// -> Pages
$router -> get('/', fn() => renderPage('home')); // Home
$router -> get('/dashboard', fn() => renderPage('dashboard')); // Dashboard

// -> Api
$router -> post('/chat/send', [$chatController, 'response']);



$router -> dispatch();

function renderPage(string $view): Response
{

    if (!ob_start()) {
        throw new RuntimeException('Não foi possível iniciar a renderização da página.');
    }

    require __DIR__ . "/views/$view.php";

    $html = ob_get_clean();
    if ($html === false) {
        throw new RuntimeException('Não foi possível renderizar a página.');
    }

    return Response::html($html);

}