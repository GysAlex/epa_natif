<?php

require_once __DIR__."/../vendor/autoload.php";
require_once __DIR__."/../utils/global.php";

use App\Controllers\PageController;


$uri = parse_url($_SERVER["REQUEST_URI"])["path"];



if($uri === "/" && $_SERVER["REQUEST_METHOD"] == "GET")
{
    PageController::home();
}

else if($uri === "/services" && $_SERVER["REQUEST_METHOD"] == "GET")
{
    PageController::services();
}
else if($uri === "/about" && $_SERVER["REQUEST_METHOD"] == "GET")
{
    PageController::about();
}
else if($uri === "/projets" && $_SERVER["REQUEST_METHOD"] == "GET")
{
    PageController::projects();
}

else if($uri === "/contact" && $_SERVER["REQUEST_METHOD"] == "GET")
{
    PageController::contact();
}


else 
{
    PageController::notFound();
}