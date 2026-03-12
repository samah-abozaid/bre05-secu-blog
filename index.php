<?php


session_start();  // ouvre une fois  et dans index.php

require "config/autoload.php";

if (empty($_SESSION['csrf-token']))
{
    $tokenManager = new CSRFTokenManager();
    $_SESSION['csrf-token'] = $tokenManager->generateCSRFToken();
}

$router = new Router();

$router->handleRequest($_GET);