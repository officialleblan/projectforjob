<?php

use App\Middleware\AuthMiddleware;
use App\Service\BookService;

$userId = AuthMiddleware::authorize();
$service = new BookService();

echo json_encode($service->getUserBooks($userId));
?>